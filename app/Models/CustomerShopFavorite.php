<?php

namespace App\Models;

use Database\Factories\CustomerShopFavoriteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerShopFavorite extends Model
{
    use HasFactory;

    protected $table = 'customer_shop_favorites';

    protected $fillable = [
        'customer_id',
        'shop_id',
        'favorited_at',
    ];

    protected function casts(): array
    {
        return [
            'favorited_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    protected static function newFactory(): CustomerShopFavoriteFactory
    {
        return CustomerShopFavoriteFactory::new();
    }
}
