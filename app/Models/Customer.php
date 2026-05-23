<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable implements CanResetPasswordContract, MustVerifyEmailContract
{
    use CanResetPassword, HasApiTokens, HasFactory, MustVerifyEmail, Notifiable;

    protected $table = 'customers';

    /**
     * @return CustomerFactory
     */
    protected static function newFactory()
    {
        return CustomerFactory::new();
    }

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_blacklisted',
        'account_status',
        'dob',
        'gender',
        'phone',
        'whatsapp',
        'profile_image',
        'bio',
        'preferences',
        'timezone',
        'language',
        'date_format',
        'time_format',
        'email_notifications',
        'push_notifications',
        'sms_notifications',
        'theme',
        'items_per_page',
        'auto_save',
        'show_tooltips',
        'compact_mode',
        'member_level',
        'region_id',
        'district_id',
        'area_id',
        'public_membership_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dob' => 'date',
            'is_blacklisted' => 'boolean',
            'preferences' => 'array',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'auto_save' => 'boolean',
            'show_tooltips' => 'boolean',
            'compact_mode' => 'boolean',
        ];
    }

    public function oauthIdentities(): HasMany
    {
        return $this->hasMany(CustomerOAuthIdentity::class);
    }

    public function loginSessions(): HasMany
    {
        return $this->hasMany(UserLoginSession::class, 'customer_id');
    }

    public function claimedSimpleCoupons(): HasMany
    {
        return $this->hasMany(CustomerClaimedSimpleCoupon::class);
    }

    public function shopFavorites(): HasMany
    {
        return $this->hasMany(CustomerShopFavorite::class);
    }

    public function blogPostFavorites(): HasMany
    {
        return $this->hasMany(CustomerBlogPostFavorite::class);
    }

    public function shopReviews(): HasMany
    {
        return $this->hasMany(ShopReview::class, 'customer_id');
    }

    /**
     * Use username in admin URLs (matches User model and frontend navigation).
     */
    public function getRouteKeyName(): string
    {
        return 'username';
    }

    /**
     * Resolve by username; allow numeric id for legacy links.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $field = $field ?? $this->getRouteKeyName();

        $customer = $this->where($field, $value)->first();

        if ($customer === null && is_numeric($value)) {
            $customer = $this->whereKey((int) $value)->first();
        }

        return $customer;
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        if (! $this->profile_image) {
            return null;
        }
        if (preg_match('#^https?://#i', $this->profile_image)) {
            return $this->profile_image;
        }

        return asset('storage/'.$this->profile_image);
    }

    protected static function booted(): void
    {
        static::creating(function (Customer $customer) {
            if (empty($customer->username)) {
                $customer->username = static::generateUsername($customer->name, $customer->email);
            } else {
                $customer->username = Str::slug($customer->username, '-');
                if (empty($customer->username)) {
                    $customer->username = static::generateUsername($customer->name, $customer->email);
                }
            }
            if (empty($customer->public_membership_number)) {
                $customer->public_membership_number = static::allocatePublicMembershipNumber();
            }
        });

        static::updating(function (Customer $customer) {
            if ($customer->isDirty('username') && filled($customer->username)) {
                $customer->username = Str::slug($customer->username, '-');
                if ($customer->username === '') {
                    $customer->username = $customer->getOriginal('username')
                        ?? static::generateUsername($customer->name, $customer->email, $customer->id);
                }
            }
        });
    }

    public static function generateUsername(string $name, ?string $email = null, ?int $excludeId = null): string
    {
        $baseUsername = Str::slug($name);
        if (empty($baseUsername) && $email) {
            $baseUsername = Str::slug(Str::before($email, '@'));
        }
        if (empty($baseUsername)) {
            $baseUsername = 'customer_'.Str::random(8);
        }

        $username = $baseUsername;
        $counter = 1;
        while (static::where('username', $username)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists()) {
            $username = $baseUsername.'-'.$counter;
            $counter++;
        }

        return $username;
    }

    /**
     * Opaque portal id (e.g. XB-D4KF9A27), distinct from URL slug username.
     */
    public static function allocatePublicMembershipNumber(): string
    {
        do {
            $code = 'XB-'.Str::upper(Str::random(8));
        } while (static::where('public_membership_number', $code)->exists());

        return $code;
    }

    public const GENDER_MALE = 'male';

    public const GENDER_FEMALE = 'female';

    public const GENDER_OTHER = 'other';

    public const GENDER_UNSPECIFIED = 'unspecified';

    /**
     * @return list<string>
     */
    public static function allowedGenders(): array
    {
        return [
            self::GENDER_MALE,
            self::GENDER_FEMALE,
            self::GENDER_OTHER,
            self::GENDER_UNSPECIFIED,
        ];
    }
}
