<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'label',
        'label_tc',
        'thumbnail_url',
        'listing_hero_image_path',
        'listing_hero_tablet_image_path',
        'listing_hero_mobile_image_path',
        'listing_hero_alt_text',
        'is_active',
        'show_in_shop_listing_tab',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_shop_listing_tab' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function categoryGroups(): HasMany
    {
        return $this->hasMany(CategoryGroup::class, 'category_id');
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class, 'category_id');
    }

    /**
     * @return HasMany<CategoryTopRanking, $this>
     */
    public function topRankings(): HasMany
    {
        return $this->hasMany(CategoryTopRanking::class)->orderBy('sort_order');
    }

    public function isRootCategory(): bool
    {
        return $this->parent_id === null;
    }

    public function simpleCoupons(): BelongsToMany
    {
        return $this->belongsToMany(SimpleCoupon::class, 'category_simple_coupon');
    }
}
