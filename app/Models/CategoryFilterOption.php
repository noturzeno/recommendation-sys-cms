<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CategoryFilterOption extends Model
{
    use HasFactory;

    public const MAX_CAROUSEL_FEATURED = 15;

    protected $fillable = [
        'group_id',
        'label',
        'label_tc',
        'sort_order',
        'thumbnail_url',
        'is_active',
        'is_carousel_featured',
        'carousel_sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_carousel_featured' => 'boolean',
            'carousel_sort_order' => 'integer',
        ];
    }

    public function categoryGroup(): BelongsTo
    {
        return $this->belongsTo(CategoryGroup::class, 'group_id');
    }

    public function shops(): BelongsToMany
    {
        return $this->belongsToMany(Shop::class, 'shop_amenities', 'option_id', 'shop_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}
