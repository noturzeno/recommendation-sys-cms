<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitePageLayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key',
        'top_banner_image_path',
        'top_banner_tablet_image_path',
        'top_banner_mobile_image_path',
        'top_banner_link_url',
        'top_banner_link_new_tab',
        'top_banner_alt_text',
        'notification_bar_enabled',
        'notification_slides',
        'hero_slides',
        'home_category_carousel',
        'faq_see_more_label',
        'faq_see_more_url',
        'search_result_settings',
        'guide_settings',
        'home_settings',
        'collaboration_settings',
    ];

    protected function casts(): array
    {
        return [
            'top_banner_link_new_tab' => 'boolean',
            'notification_bar_enabled' => 'boolean',
            'notification_slides' => 'array',
            'hero_slides' => 'array',
            'home_category_carousel' => 'array',
            'search_result_settings' => 'array',
            'guide_settings' => 'array',
            'home_settings' => 'array',
            'collaboration_settings' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultHomeCategoryCarousel(): array
    {
        return [
            'title' => '想搵乜好機？',
            'subtitle' => '不管是販賣商品、休閒遊戲或自助服務，我們一應俱全，輕鬆滿足各種場地需求。',
            'items' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultHomeSettings(): array
    {
        return [
            'featured_promos_section' => [
                'title' => '精選優惠',
                'subtitle' => '精挑細選最新優惠，帶給你最划算的玩樂與消費體驗。',
                'items' => [],
            ],
            'coupons_section' => [
                'title' => '優惠劵',
                'subtitle' => '精選超值優惠券，即領即用，讓你輕鬆享受最抵消費體驗。',
                'see_more_label' => '查看更多',
                'see_more_url' => '/coupons',
            ],
            'top_ranking_section' => [
                'title' => '至 Top 排行榜',
                'subtitle' => '網羅熱門排行榜單，帶你掌握最受歡迎的吃喝玩樂資訊。',
            ],
            'info_section' => [
                'title' => 'xBirds 情報區',
                'subtitle' => '掌握獨家玩樂情報，讓你成為 xBirds 達人！',
                'see_more_label' => '查看更多',
                'see_more_url' => '/blog',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 12,
            ],
            'latest_promos_section' => [
                'title' => '更多著數 🤩 機不可失！',
                'subtitle' => '集合更多精明著數推介，讓你日日都有驚喜優惠。',
                'items' => [],
            ],
            'guide_section' => [
                'title' => 'xBirds 專屬攻略',
                'subtitle' => '精心整理專屬攻略資訊，帶你輕鬆掌握玩樂消費秘訣與精選路線。',
                'see_more_label' => '查看更多',
                'see_more_url' => '/blog',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 12,
            ],
            'popular_locations_section' => [
                'title' => '人氣機地 🤩 等你發掘！',
                'subtitle' => '最受歡迎的人氣推介都在這裡，錯過就太可惜了！',
                'regions' => [],
                'shops_by_region' => [],
            ],
            'features_section' => [
                'title' => 'xBirds 特色',
                'subtitle' => '我們帶你發掘生活中每一個精彩時刻！',
                'items' => [
                    ['image' => null, 'label' => '搜羅特色好「機」'],
                    ['image' => null, 'label' => '分享優惠及資訊情報'],
                    ['image' => null, 'label' => '發掘 X 個生活趣味'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultGuideSettings(): array
    {
        return [
            'featured_promos_section' => [
                'title' => '精選優惠',
                'subtitle' => null,
                'see_more_label' => '查看更多',
                'see_more_url' => '/coupons',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSearchResultSettings(): array
    {
        return [
            'search_placeholder' => '探索機種 / 優惠/ 資訊',
            'tabs' => [
                ['key' => 'shops', 'label_tc' => '機/商戶'],
                ['key' => 'offers', 'label_tc' => '優惠'],
                ['key' => 'info', 'label_tc' => '資訊'],
            ],
            'filter_category_id' => null,
            'empty_title' => '找不到符合條件的結果',
            'empty_subtitle' => '請嘗試調整篩選條件或重設篩選。',
            'sort_options' => [
                ['value' => 'popular', 'label' => '最受歡迎'],
                ['value' => 'ranking', 'label' => '綜合排名'],
            ],
            'offers_sections' => [
                'featured_promos' => [
                    'title' => '精選優惠',
                    'subtitle' => null,
                ],
                'coupons' => [
                    'title' => '優惠卷',
                    'subtitle' => '精選超值優惠券，即領即用，讓你輕鬆享受最抵消費體驗。',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                ],
                'latest_promos' => [
                    'title' => '雀數推介',
                    'subtitle' => '集合更多精明著數推介，讓你日日都有驚喜優惠。',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                    'items' => [],
                ],
            ],
            'info_section' => [
                'title' => 'xBirds 情報區',
                'subtitle' => 'Your one-stop platform for vending machines, arcades and more.',
                'see_more_label' => '查看更多',
                'see_more_url' => '/blog',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 12,
            ],
            'guide_section' => [
                'title' => 'xBirds 專屬攻略',
                'subtitle' => 'Your one-stop platform for vending machines, arcades and more.',
                'see_more_label' => '查看更多',
                'see_more_url' => '/blog',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 12,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultCollaborationSettings(): array
    {
        return [
            'hero' => [
                'heading_line1' => 'XBirds',
                'heading_line2' => '與你一起探索生活',
                'tagline' => '探索好「機」',
                'image_path' => null,
            ],
            'collaboration_tabs' => [
                [
                    'label' => '廣告投放',
                    'items' => [
                        ['title' => '彈出式廣告', 'image_path' => null, 'contact_url' => '', 'download_label' => '下載更多資訊', 'download_url' => ''],
                        ['title' => '置頂橫額廣告', 'image_path' => null, 'contact_url' => '', 'download_label' => '下載更多資訊', 'download_url' => ''],
                        ['title' => '置底橫額廣告', 'image_path' => null, 'contact_url' => '', 'download_label' => '下載更多資訊', 'download_url' => ''],
                        ['title' => '覆蓋式廣告', 'image_path' => null, 'contact_url' => '', 'download_label' => '下載更多資訊', 'download_url' => ''],
                        ['title' => '長型/方型廣告', 'image_path' => null, 'contact_url' => '', 'download_label' => '下載更多資訊', 'download_url' => ''],
                    ],
                ],
                ['label' => '內容營銷', 'items' => []],
                ['label' => '優惠推廣', 'items' => []],
                ['label' => '聯承合作', 'items' => []],
            ],
            'merchant_section' => [
                'title' => '歡迎提供商戶資訊',
                'subtitle' => 'xBirds免費為大家在平台上建立你的商戶專頁，助你提升品牌知名度與銷售效益。',
                'image_path' => null,
                'cta_label' => '提供資訊',
                'cta_url' => '',
            ],
            'faq_section' => [
                'title' => '常見問題',
                'see_more_label' => '查看更多',
                'see_more_url' => '',
                'items' => [
                    ['question' => '', 'answer' => '', 'images' => []],
                ],
            ],
        ];
    }

    public static function forPageKey(string $pageKey): self
    {
        return static::query()->firstOrCreate(
            ['page_key' => $pageKey],
            [
                'notification_slides' => [],
                'hero_slides' => [],
                'notification_bar_enabled' => false,
                'top_banner_link_new_tab' => false,
            ]
        );
    }
}
