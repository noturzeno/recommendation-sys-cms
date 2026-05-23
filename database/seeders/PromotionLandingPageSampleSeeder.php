<?php

namespace Database\Seeders;

use App\Models\PromotionLandingPage;
use Illuminate\Database\Seeder;

/**
 * Sample promotion landing — Chinese copy aligned with the Selected Featured Promotion Figma frame.
 *
 * Run: php artisan db:seed --class=PromotionLandingPageSampleSeeder
 */
class PromotionLandingPageSampleSeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $seed, int $w = 600, int $h = 400) => "https://picsum.photos/seed/{$seed}/{$w}/{$h}";

        $blocks = [
            [
                'type' => 'hero',
                'title' => '官方限时秒杀活动 | 超值优惠等你来抢',
                'subtitle' => null,
                'cta_label' => '立即参与',
                'cta_url' => '#join',
                'image_desktop' => $img('cn-hero-d', 1920, 480),
                'image_tablet' => $img('cn-hero-t', 1200, 400),
                'image_mobile' => $img('cn-hero-m', 800, 520),
                'alt_text' => '限时秒杀活动主视觉',
            ],
            [
                'type' => 'banner',
                'image' => $img('cn-sale-banner', 1920, 200),
                'link_url' => '#flash',
                'alt_text' => 'SALE 促销横幅',
            ],
            [
                'type' => 'deal_strip',
                'section_title' => '精品套餐',
                'badge_label' => null,
                'items' => [
                    [
                        'image' => $img('cn-p1', 320, 320),
                        'title' => '精选套餐A',
                        'discount_text' => '¥19.9',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-p2', 320, 320),
                        'title' => '限定礼包',
                        'discount_text' => '¥9.9',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-p3', 320, 320),
                        'title' => '会员周卡',
                        'discount_text' => '¥29.0',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-p4', 320, 320),
                        'title' => '秒杀福袋',
                        'discount_text' => '¥9.90',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-p5', 320, 320),
                        'title' => '双人套票',
                        'discount_text' => '¥199.00',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-p6', 320, 320),
                        'title' => '体验券',
                        'discount_text' => '¥0.01',
                        'button_label' => '立即购买',
                        'button_url' => '#',
                    ],
                ],
            ],
            [
                'type' => 'deal_strip',
                'section_title' => '热门推荐',
                'badge_label' => '热卖中 · 限量供货 · 今日特惠',
                'items' => [
                    [
                        'image' => $img('cn-h1', 320, 320),
                        'title' => '周末畅玩卡',
                        'discount_text' => '¥88.00',
                        'button_label' => '立即抢购',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-h2', 320, 320),
                        'title' => '亲子套票',
                        'discount_text' => '¥128.00',
                        'button_label' => '立即抢购',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-h3', 320, 320),
                        'title' => '夜场特惠',
                        'discount_text' => '¥39.90',
                        'button_label' => '点击领取',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-h4', 320, 320),
                        'title' => '新客礼包',
                        'discount_text' => '¥19.00',
                        'button_label' => '查看详情',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-h5', 320, 320),
                        'title' => '积分兑换券',
                        'discount_text' => '¥9.90',
                        'button_label' => '去下单',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-h6', 320, 320),
                        'title' => '限量周边',
                        'discount_text' => '¥59.00',
                        'button_label' => '立即抢购',
                        'button_url' => '#',
                    ],
                ],
            ],
            [
                'type' => 'category_grid',
                'section_title' => '精选美食',
                'theme' => 'light',
                'items' => [
                    [
                        'image' => $img('cn-food1', 640, 420),
                        'title' => '招牌炒饭',
                        'body' => '明火现炒，粒粒分明。限时供应，售完即止。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-food2', 640, 420),
                        'title' => '香辣烤翅',
                        'body' => '秘制酱料腌制，外酥里嫩。今日特惠热卖中。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-food3', 640, 420),
                        'title' => '鲜果茶饮',
                        'body' => '当季水果现制，清爽解腻。限量供货。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-food4', 640, 420),
                        'title' => '精致甜点',
                        'body' => '主厨推荐，适合分享。具体以门店为准。',
                        'link_url' => '#',
                    ],
                ],
            ],
            [
                'type' => 'category_grid',
                'section_title' => '数码家电',
                'theme' => 'lilac',
                'items' => [
                    [
                        'image' => $img('cn-digi1', 640, 420),
                        'title' => '游戏手柄套装',
                        'body' => '多平台兼容，手感舒适。活动价以页面为准。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-digi2', 640, 420),
                        'title' => '头戴耳机',
                        'body' => '降噪续航升级，沉浸式体验。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-digi3', 640, 420),
                        'title' => '便携相机',
                        'body' => '轻巧出行，记录精彩瞬间。',
                        'link_url' => '#',
                    ],
                    [
                        'image' => $img('cn-digi4', 640, 420),
                        'title' => '智能小家电',
                        'body' => '厨房生活好帮手，数量有限。',
                        'link_url' => '#',
                    ],
                ],
            ],
            [
                'type' => 'media_grid',
                'section_title' => '玩家天地',
                'items' => [
                    ['image' => $img('cn-play1', 500, 500), 'caption' => null, 'link_url' => null],
                    ['image' => $img('cn-play2', 500, 500), 'caption' => null, 'link_url' => null],
                    ['image' => $img('cn-play3', 500, 500), 'caption' => null, 'link_url' => null],
                    ['image' => $img('cn-play4', 500, 500), 'caption' => null, 'link_url' => null],
                ],
            ],
            [
                'type' => 'richtext_cta',
                'body_html' => '<p><strong style="color:#0057ff;">活动规则</strong></p><ul><li>活动时间内下单即可享受页面标示优惠价格。</li><li><span style="color:#e60012;">部分商品限量供货，售罄后不再补货。</span></li><li>优惠券不可与其他活动叠加使用，详见券面说明。</li><li>如有疑问请联系在线客服，最终解释权归主办方所有。</li></ul>',
                'cta_label' => '查看详情',
                'cta_url' => '#rules',
            ],
            [
                'type' => 'comparison_table',
                'section_title' => '价格详情',
                'column_headers' => ['门票价格', '包含内容', '备注'],
                'rows' => [
                    [
                        'feature_label' => '单人通票',
                        'cells' => [
                            ['kind' => 'text', 'text' => '¥88'],
                            ['kind' => 'text', 'text' => '全场通用'],
                            ['kind' => 'text', 'text' => '平日有效'],
                        ],
                    ],
                    [
                        'feature_label' => '双人套票',
                        'cells' => [
                            ['kind' => 'text', 'text' => '¥158'],
                            ['kind' => 'text', 'text' => '指定区域'],
                            ['kind' => 'text', 'text' => '周末需预约'],
                        ],
                    ],
                    [
                        'feature_label' => '家庭套票',
                        'cells' => [
                            ['kind' => 'text', 'text' => '¥228'],
                            ['kind' => 'text', 'text' => '2大1小'],
                            ['kind' => 'text', 'text' => '节假日加价以现场为准'],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'comparison_table',
                'section_title' => '活动排期',
                'column_headers' => ['日期', '时间', '场次说明'],
                'rows' => [
                    [
                        'feature_label' => '1',
                        'cells' => [
                            ['kind' => 'text', 'text' => '6月1日'],
                            ['kind' => 'text', 'text' => '10:00–12:00'],
                            ['kind' => 'text', 'text' => '开幕专场'],
                        ],
                    ],
                    [
                        'feature_label' => '2',
                        'cells' => [
                            ['kind' => 'text', 'text' => '6月1日'],
                            ['kind' => 'text', 'text' => '14:00–16:00'],
                            ['kind' => 'text', 'text' => '互动体验'],
                        ],
                    ],
                    [
                        'feature_label' => '3',
                        'cells' => [
                            ['kind' => 'text', 'text' => '6月2日'],
                            ['kind' => 'text', 'text' => '10:00–12:00'],
                            ['kind' => 'text', 'text' => '限量秒杀'],
                        ],
                    ],
                    [
                        'feature_label' => '4',
                        'cells' => [
                            ['kind' => 'text', 'text' => '6月2日'],
                            ['kind' => 'text', 'text' => '15:00–17:00'],
                            ['kind' => 'text', 'text' => '会员专场'],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'banner',
                'image' => $img('cn-balloons', 1920, 360),
                'link_url' => '#join',
                'alt_text' => '促销气球与折扣氛围图',
            ],
            [
                'type' => 'media_grid',
                'section_title' => '活动掠影',
                'items' => [
                    ['image' => $img('cn-feat1', 800, 800), 'caption' => null, 'link_url' => null],
                ],
            ],
            [
                'type' => 'richtext_cta',
                'body_html' => '<p><strong>精彩亮点</strong></p><p>全新机台与互动装置已就绪，欢迎到店体验。名额有限，建议提前锁定场次。</p>',
                'cta_label' => '立即参与',
                'cta_url' => '#join',
            ],
            [
                'type' => 'media_grid',
                'section_title' => '亲子时光',
                'items' => [
                    ['image' => $img('cn-feat2', 800, 800), 'caption' => null, 'link_url' => null],
                ],
            ],
            [
                'type' => 'richtext_cta',
                'body_html' => '<p><strong>用户评价</strong></p><ul><li>体验非常好，环境整洁</li><li>工作人员很耐心，孩子玩得很开心</li><li>性价比不错，会再来</li></ul>',
                'cta_label' => '查看详情',
                'cta_url' => '#reviews',
            ],
            [
                'type' => 'media_grid',
                'section_title' => '宣传视频',
                'items' => [
                    [
                        'image' => 'https://placehold.co/1200x675/111111/888888?text=Video',
                        'caption' => null,
                        'link_url' => '#',
                    ],
                ],
            ],
            [
                'type' => 'deal_strip',
                'section_title' => '热门活动推荐',
                'badge_label' => null,
                'items' => [
                    [
                        'image' => $img('cn-b1', 280, 280),
                        'title' => '限时秒杀专场',
                        'discount_text' => '热卖中',
                        'button_label' => '去下单',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-b2', 280, 280),
                        'title' => '会员日加倍积分',
                        'discount_text' => '今日特惠',
                        'button_label' => '点击领取',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-b3', 280, 280),
                        'title' => '新客专享礼包',
                        'discount_text' => '限量供货',
                        'button_label' => '查看详情',
                        'button_url' => '#',
                    ],
                    [
                        'image' => $img('cn-b4', 280, 280),
                        'title' => '夜场通玩',
                        'discount_text' => '¥39.9起',
                        'button_label' => '立即抢购',
                        'button_url' => '#',
                    ],
                ],
            ],
        ];

        PromotionLandingPage::query()->updateOrCreate(
            ['slug' => 'featured-summer-sale-sample'],
            [
                'title' => '官方限时秒杀活动',
                'status' => PromotionLandingPage::STATUS_PUBLISHED,
                'published_at' => now(),
                'meta_title' => '官方限时秒杀活动 | 超值优惠等你来抢',
                'meta_description' => '精选美食、数码家电、玩家天地、价格详情与活动排期。首页、活动详情、优惠券、我的订单、联系我们等入口请在全站导航中配置。',
                'blocks' => $blocks,
            ]
        );
    }
}
