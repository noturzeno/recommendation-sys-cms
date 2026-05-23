<?php

namespace App\Models;

use Database\Factories\SimpleCouponFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimpleCoupon extends Model
{
    use HasFactory;

    /**
     * @return SimpleCouponFactory
     */
    protected static function newFactory()
    {
        return SimpleCouponFactory::new();
    }

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const CTA_CLAIM = 'claim';

    public const CTA_LINK = 'link';

    public const CTA_DISABLED = 'disabled';

    protected $fillable = [
        'title',
        'short_description',
        'brand_name',
        'cta_type',
        'cta_label',
        'slug',
        'detail_url',
        'thumbnail_image',
        'content_html',
        'expires_at',
        'status',
        'sort_order',
        'is_featured',
        'hit_score',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'hit_score' => 'integer',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function ctaTypes(): array
    {
        return [
            self::CTA_CLAIM,
            self::CTA_LINK,
            self::CTA_DISABLED,
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_simple_coupon');
    }

    public function blogPosts(): BelongsToMany
    {
        return $this->belongsToMany(BlogPost::class, 'blog_post_simple_coupon');
    }

    public function customerClaims(): HasMany
    {
        return $this->hasMany(CustomerClaimedSimpleCoupon::class, 'simple_coupon_id');
    }

    public function displayCtaLabel(): string
    {
        if (is_string($this->cta_label) && trim($this->cta_label) !== '') {
            return trim($this->cta_label);
        }

        return match ($this->cta_type) {
            self::CTA_CLAIM => '領取',
            self::CTA_DISABLED => '已領取',
            default => '詳情',
        };
    }
}
