<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'title',
        'description',
        'cta_url',
        'banner_url',
        'expiry_date',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'datetime',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
