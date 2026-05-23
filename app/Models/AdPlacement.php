<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdPlacement extends Model
{
    protected $fillable = [
        'key',
        'label',
        'google_enabled',
        'custom_enabled',
        'google_ad_slot',
        'google_ad_format',
        'google_full_width_responsive',
        'custom_image_url',
        'custom_target_url',
        'custom_alt_text',
        'custom_html',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'google_enabled' => 'boolean',
            'custom_enabled' => 'boolean',
            'google_full_width_responsive' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
