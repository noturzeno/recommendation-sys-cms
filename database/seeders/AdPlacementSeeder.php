<?php

namespace Database\Seeders;

use App\Models\AdPlacement;
use Illuminate\Database\Seeder;

class AdPlacementSeeder extends Seeder
{
    public function run(): void
    {
        $placements = [
            [
                'key' => 'homepage_primary',
                'label' => 'Homepage – primary',
                'sort_order' => 0,
            ],
            [
                'key' => 'homepage_secondary',
                'label' => 'Homepage – secondary',
                'sort_order' => 1,
            ],
            [
                'key' => 'homepage_inline_banner_1',
                'label' => 'Homepage – inline banner 1 (1330×160)',
                'sort_order' => 2,
            ],
            [
                'key' => 'homepage_inline_banner_2',
                'label' => 'Homepage – inline banner 2 (1330×160)',
                'sort_order' => 3,
            ],
            [
                'key' => 'homepage_inline_banner_3',
                'label' => 'Homepage – inline banner 3 (1330×160)',
                'sort_order' => 4,
            ],
            [
                'key' => 'homepage_gdn_1',
                'label' => 'Homepage – GDN 1 (728×90)',
                'sort_order' => 5,
            ],
            [
                'key' => 'homepage_gdn_2',
                'label' => 'Homepage – GDN 2 (728×90)',
                'sort_order' => 6,
            ],
            [
                'key' => 'homepage_gdn_3',
                'label' => 'Homepage – GDN 3 (728×90)',
                'sort_order' => 7,
            ],
            [
                'key' => 'homepage_sidebar_floating',
                'label' => 'Homepage – floating sidebar (160×600)',
                'sort_order' => 8,
            ],
            [
                'key' => 'coupon_listing_leaderboard_large',
                'label' => 'Coupon listing – large leaderboard (1330×160)',
                'sort_order' => 10,
            ],
            [
                'key' => 'coupon_listing_leaderboard',
                'label' => 'Coupon listing – leaderboard (728×90)',
                'sort_order' => 11,
            ],
            [
                'key' => 'coupon_listing_footer_banner',
                'label' => 'Coupon listing – footer banner (1330×250)',
                'sort_order' => 12,
            ],
            [
                'key' => 'search_result_sidebar',
                'label' => 'Search result – sidebar (160×600)',
                'sort_order' => 20,
            ],
            [
                'key' => 'search_result_leaderboard_top',
                'label' => 'Search result – top leaderboard (728×90)',
                'sort_order' => 21,
            ],
            [
                'key' => 'search_result_leaderboard_mid',
                'label' => 'Search result – inline leaderboard (728×90)',
                'sort_order' => 22,
            ],
            [
                'key' => 'search_result_inline_banner',
                'label' => 'Search result – inline banner (1040×160)',
                'sort_order' => 23,
            ],
            [
                'key' => 'search_result_footer_large',
                'label' => 'Search result – footer large (1330×160)',
                'sort_order' => 24,
            ],
            [
                'key' => 'search_result_footer_banner',
                'label' => 'Search result – footer banner (728×90)',
                'sort_order' => 25,
            ],
            [
                'key' => 'guide_inline_banner',
                'label' => 'Guide page – inline banner (728×90)',
                'sort_order' => 30,
            ],
            [
                'key' => 'guide_leaderboard',
                'label' => 'Guide page – leaderboard (728×90)',
                'sort_order' => 31,
            ],
            [
                'key' => 'guide_footer_banner',
                'label' => 'Guide page – footer banner (1330×250)',
                'sort_order' => 32,
            ],
            [
                'key' => 'shop_detail_sidebar_top',
                'label' => 'Shop detail – sidebar top (160×600)',
                'sort_order' => 40,
            ],
            [
                'key' => 'shop_detail_sidebar_mid',
                'label' => 'Shop detail – sidebar mid (160×600)',
                'sort_order' => 41,
            ],
            [
                'key' => 'shop_detail_sidebar_bottom',
                'label' => 'Shop detail – sidebar bottom (160×600)',
                'sort_order' => 42,
            ],
            [
                'key' => 'shop_detail_inline_leaderboard',
                'label' => 'Shop detail – inline leaderboard (728×90)',
                'sort_order' => 43,
            ],
            [
                'key' => 'shop_detail_footer_banner',
                'label' => 'Shop detail – footer banner (1330×250)',
                'sort_order' => 44,
            ],
        ];

        foreach ($placements as $row) {
            AdPlacement::updateOrCreate(
                ['key' => $row['key']],
                [
                    'label' => $row['label'],
                    'sort_order' => $row['sort_order'],
                    'google_enabled' => false,
                    'custom_enabled' => false,
                ]
            );
        }
    }
}
