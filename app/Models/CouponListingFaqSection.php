<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponListingFaqSection extends Model
{
    use HasFactory;

    public const LAYOUT_COLLAPSED = 'collapsed';

    public const LAYOUT_EXPANDED_SINGLE = 'expanded_single';

    public const LAYOUT_EXPANDED_CAROUSEL = 'expanded_carousel';

    protected $fillable = [
        'question',
        'answer_html',
        'layout_mode',
        'preview_images',
        'expanded_images',
        'cta_label',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'preview_images' => 'array',
            'expanded_images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function layoutModes(): array
    {
        return [
            self::LAYOUT_COLLAPSED,
            self::LAYOUT_EXPANDED_SINGLE,
            self::LAYOUT_EXPANDED_CAROUSEL,
        ];
    }
}
