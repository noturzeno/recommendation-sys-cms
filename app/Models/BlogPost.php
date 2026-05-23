<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogPost extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    public const SORT_LATEST = 'latest';

    public const SORT_RANKING = 'ranking';

    public const SORT_POPULAR = 'popular';

    public const GUIDE_BADGE_DEALS = 'deals';

    public const GUIDE_BADGE_POINTS_REWARD = 'points_reward';

    public const GUIDE_BADGE_EDITOR_PICK = 'editor_pick';

    protected $fillable = [
        'admin_id',
        'blog_category_id',
        'primary_category_id',
        'primary_shop_id',
        'primary_simple_coupon_id',
        'title_en',
        'title_tc',
        'slug',
        'excerpt_en',
        'excerpt_tc',
        'content_en',
        'content_tc',
        'image_url',
        'featured_image_url',
        'meta_title_en',
        'meta_title_tc',
        'meta_description_en',
        'meta_description_tc',
        'meta_image',
        'published_at',
        'status',
        'views_count',
        'likes_count',
        'is_featured',
        'is_sponsored',
        'guide_badge_type',
        'show_promotion',
        'promo_highlights',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_sponsored' => 'boolean',
            'show_promotion' => 'boolean',
            'promo_highlights' => 'array',
            'views_count' => 'integer',
            'likes_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /** Editorial / admin listing category (情報區 tabs). */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /** Primary marketplace category shown first on cards (e.g. 室內玩樂場). */
    public function primaryCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'primary_category_id');
    }

    /** Marketplace categories used for 機種 filters and card tag lines. */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'blog_post_category');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'blog_post_tag');
    }

    public function simpleCoupons(): BelongsToMany
    {
        return $this->belongsToMany(SimpleCoupon::class, 'blog_post_simple_coupon');
    }

    public function primarySimpleCoupon(): BelongsTo
    {
        return $this->belongsTo(SimpleCoupon::class, 'primary_simple_coupon_id');
    }

    public function primaryShop(): BelongsTo
    {
        return $this->belongsTo(Shop::class, 'primary_shop_id');
    }

    /** Branch locations for sidebar 分店網絡. */
    public function shops(): BelongsToMany
    {
        return $this->belongsToMany(Shop::class, 'blog_post_shop');
    }

    public function customerFavorites(): HasMany
    {
        return $this->hasMany(CustomerBlogPostFavorite::class, 'blog_post_id');
    }

    public function titleForLocale(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'tc') {
            return (string) ($this->title_tc ?: $this->title_en);
        }

        return (string) ($this->title_en ?: $this->title_tc);
    }

    public function excerptForLocale(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'tc') {
            return $this->excerpt_tc ?: $this->excerpt_en;
        }

        return $this->excerpt_en ?: $this->excerpt_tc;
    }

    public function contentForLocale(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'tc') {
            return $this->content_tc ?: $this->content_en;
        }

        return $this->content_en ?: $this->content_tc;
    }

    /**
     * @return list<string>
     */
    public function promoHighlightsList(): array
    {
        return array_values(array_filter(
            array_map('strval', $this->promo_highlights ?? []),
            fn (string $line) => trim($line) !== ''
        ));
    }

    public function showDealsLabel(): bool
    {
        return (bool) $this->is_featured;
    }

    public function showPromotionHeader(): bool
    {
        return (bool) $this->show_promotion;
    }

    public function displayGuideBadgeLabel(): ?string
    {
        return match ($this->guide_badge_type) {
            self::GUIDE_BADGE_DEALS => '著數優惠',
            self::GUIDE_BADGE_POINTS_REWARD => '積分獎賞',
            self::GUIDE_BADGE_EDITOR_PICK, 'xbirds_pick' => '編輯推介',
            default => null,
        };
    }

    public function displayGuideBadgeColor(): ?string
    {
        return match ($this->guide_badge_type) {
            self::GUIDE_BADGE_DEALS => '#CF0000',
            self::GUIDE_BADGE_POINTS_REWARD => '#CE0086',
            self::GUIDE_BADGE_EDITOR_PICK, 'xbirds_pick' => '#0000FF',
            default => null,
        };
    }

    /**
     * Use slug in URLs (e.g. /admin/content/blog-posts/my-post-slug/edit).
     * Fall back to id when slug is null for backward compatibility.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getRouteKey(): mixed
    {
        return $this->slug ?? $this->id;
    }
}
