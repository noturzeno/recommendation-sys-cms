<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalDocument extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_TERMS_AND_CONDITIONS = 'terms_and_conditions';

    public const TYPE_PRIVACY = 'privacy';

    public const TYPE_MERCHANT_TERMS_OF_SERVICE = 'merchant_terms_of_service';

    public const TYPE_COPYRIGHT_POLICY = 'copyright_policy';

    /**
     * Fixed legal document keys that should always exist.
     *
     * @var array<int, string>
     */
    public const FIXED_TYPES = [
        self::TYPE_TERMS_AND_CONDITIONS,
        self::TYPE_PRIVACY,
        self::TYPE_MERCHANT_TERMS_OF_SERVICE,
        self::TYPE_COPYRIGHT_POLICY,
    ];

    protected $fillable = [
        'type',
        'updated_date',
        'banner_image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'updated_date' => 'date',
            'is_active' => 'bool',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function fixedTypeLabels(): array
    {
        return [
            self::TYPE_TERMS_AND_CONDITIONS => 'Terms and Conditions',
            self::TYPE_PRIVACY => 'Privacy Policy',
            self::TYPE_MERCHANT_TERMS_OF_SERVICE => 'Merchant Terms of Service',
            self::TYPE_COPYRIGHT_POLICY => 'Copyright Policy',
        ];
    }

    public static function labelForType(string $type): string
    {
        return self::fixedTypeLabels()[$type] ?? ucwords(str_replace('_', ' ', $type));
    }

    /**
     * Get the translations for the legal document.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(LegalDocumentTranslation::class);
    }

    /**
     * Get translation for a specific locale.
     */
    public function translation(?string $locale = null): ?LegalDocumentTranslation
    {
        $locale = $locale ?? app()->getLocale();

        return $this->translations()->where('locale', $locale)->first();
    }

    /**
     * Get description for a specific locale.
     */
    public function getDescription(?string $locale = null): ?string
    {
        $translation = $this->translation($locale);

        return $translation?->description;
    }
}
