<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'label',
        'label_en',
        'slug',
        'address',
        'description',
        'phone',
        'business_hours',
        'google_map_url',
        'rating_avg',
        'price_range_display',
        'is_active',
        'is_recommended',
        'is_sponsored',
        'sponsorship_sort_order',
        'card_badge',
        'promo_highlight',
        'promo_highlight_2',
        'listing_sort_order',
        'content_details',
        'content_important_info',
        'content_activities',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_recommended' => 'boolean',
            'is_sponsored' => 'boolean',
            'sponsorship_sort_order' => 'integer',
            'listing_sort_order' => 'integer',
            'rating_avg' => 'float',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Additional categories (e.g. sub-categories) this shop is linked to.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'shop_categories', 'shop_id', 'category_id')
            ->withTimestamps();
    }

    public function filterOptions(): BelongsToMany
    {
        return $this->belongsToMany(CategoryFilterOption::class, 'shop_amenities', 'shop_id', 'option_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(ShopGallery::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(ShopPromotion::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ShopReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', ShopReview::STATUS_APPROVED);
    }

    public function blogPosts(): BelongsToMany
    {
        return $this->belongsToMany(BlogPost::class, 'blog_post_shop');
    }

    public function products(): HasMany
    {
        return $this->hasMany(ShopProduct::class)->orderBy('sort_order');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(ShopBranch::class)->orderBy('sort_order')->orderBy('id');
    }

    public function customerFavorites(): HasMany
    {
        return $this->hasMany(CustomerShopFavorite::class);
    }
}
