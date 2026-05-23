<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqCategory extends Model
{
    use HasFactory;

    public const ICON_ABOUT = 'about';

    public const ICON_ACCOUNT = 'account';

    public const ICON_MERCHANT = 'merchant';

    public const ICON_REVIEWS = 'reviews';

    public const ICON_COUPONS = 'coupons';

    public const ICON_FEATURES = 'features';

    public const ICON_PARTNER = 'partner';

    protected $fillable = [
        'slug',
        'label',
        'icon_key',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<FaqItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(FaqItem::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<FaqItem, $this>
     */
    public function activeItems(): HasMany
    {
        return $this->items()->where('is_active', true);
    }

    /**
     * @return array<int, string>
     */
    public static function iconKeys(): array
    {
        return [
            self::ICON_ABOUT,
            self::ICON_ACCOUNT,
            self::ICON_MERCHANT,
            self::ICON_REVIEWS,
            self::ICON_COUPONS,
            self::ICON_FEATURES,
            self::ICON_PARTNER,
        ];
    }
}
