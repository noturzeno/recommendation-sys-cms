<?php

namespace App\Models;

use Database\Factories\CustomerClaimedSimpleCouponFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerClaimedSimpleCoupon extends Model
{
    use HasFactory;

    protected $table = 'customer_claimed_simple_coupons';

    protected $fillable = [
        'customer_id',
        'simple_coupon_id',
        'claimed_at',
        'voided_at',
        'not_applicable_reason',
    ];

    protected function casts(): array
    {
        return [
            'claimed_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function simpleCoupon(): BelongsTo
    {
        return $this->belongsTo(SimpleCoupon::class);
    }

    protected static function newFactory(): CustomerClaimedSimpleCouponFactory
    {
        return CustomerClaimedSimpleCouponFactory::new();
    }
}
