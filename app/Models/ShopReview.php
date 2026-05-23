<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'customer_id',
        'rating',
        'title',
        'comment',
        'tags',
        'visit_date',
        'helpful_count',
        'images',
        'status',
        'admin_reply',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'visit_date' => 'date',
            'helpful_count' => 'integer',
            'images' => 'array',
        ];
    }

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_HIDDEN = 'hidden';

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function statusDisplayLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => '已批核',
            self::STATUS_PENDING => '待批核',
            self::STATUS_HIDDEN => '已否決',
            default => $this->status,
        };
    }
}
