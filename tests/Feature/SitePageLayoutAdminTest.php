<?php

namespace Tests\Feature;

use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SitePageLayoutAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function homeBannerPayload(array $overrides = []): array
    {
        return array_merge([
            'top_banner_link_new_tab' => '0',
            'clear_top_banner_desktop' => '0',
            'clear_top_banner_tablet' => '0',
            'clear_top_banner_mobile' => '0',
            'current_top_banner_image_desktop' => '',
            'current_top_banner_image_tablet' => '',
            'current_top_banner_image_mobile' => '',
        ], $overrides);
    }

    protected function emptyHeroSlideFormRow(): array
    {
        return [
            'image_desktop' => '',
            'image_tablet' => '',
            'image_mobile' => '',
            'link_url' => '',
            'alt' => '',
        ];
    }

    protected function actingAsSuperAdmin(): User
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->admin()->create();
        $user->assignRole('super-admin');
        $this->actingAs($user);

        return $user;
    }

    public function test_guest_cannot_update_home_banner(): void
    {
        $response = $this->put(route('admin.page.home.update'), $this->homeBannerPayload());

        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_cannot_update_notifications(): void
    {
        $response = $this->put(route('admin.page.notifications.update', ['pageKey' => 'home']), [
            'notification_bar_enabled' => true,
            'notification_slides' => [['html' => 'Test']],
        ]);

        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_cannot_update_collaboration_page(): void
    {
        $response = $this->put(route('admin.page.collaboration.update'), [
            'hero' => ['heading_line1' => 'XBirds'],
        ]);

        $response->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_update_notification_slides_and_strips_script(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->from(route('admin.page.notifications.edit', ['pageKey' => 'home']))->put(route('admin.page.notifications.update', ['pageKey' => 'home']), [
            'notification_bar_enabled' => '1',
            'notification_slides' => [
                ['html' => '<strong>Bold</strong><script>alert(1)</script><a href="https://example.com">x</a>'],
            ],
        ]);

        $response->assertRedirect(route('admin.page.notifications.edit', ['pageKey' => 'home']));
        $response->assertSessionHas('success');

        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $this->assertNotNull($layout);
        $this->assertTrue($layout->notification_bar_enabled);
        $slides = $layout->notification_slides;
        $this->assertIsArray($slides);
        $this->assertNotEmpty($slides);
        $html = $slides[0]['html'];
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('<strong>Bold</strong>', $html);
    }

    public function test_super_admin_can_open_collaboration_page_editor(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.collaboration.edit'));

        $response->assertOk();
        $response->assertSee('Collaboration Page');
        $response->assertSee('Hero section');
    }

    public function test_super_admin_can_update_collaboration_settings(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('collaboration');

        $payload = [
            'hero' => [
                'heading_line1' => 'XBirds',
                'heading_line2' => '與你一起探索生活',
                'tagline' => '探索好「機」',
                'image_path' => 'https://example.com/hero.jpg',
            ],
            'collaboration_tabs' => [
                [
                    'label' => '廣告投放',
                    'items' => [
                        [
                            'title' => '彈出式廣告',
                            'image_path' => 'https://example.com/ad-popup.jpg',
                            'contact_url' => 'https://example.com/contact',
                            'download_label' => '下載更多資訊',
                            'download_url' => 'https://example.com/download',
                        ],
                    ],
                ],
                [
                    'label' => '內容營銷',
                    'items' => [],
                ],
            ],
            'merchant_section' => [
                'title' => '歡迎提供商戶資訊',
                'subtitle' => 'xBirds免費為大家在平台上建立你的商戶專頁',
                'image_path' => 'https://example.com/merchant.jpg',
                'cta_label' => '提供資訊',
                'cta_url' => 'https://example.com/merchant-info',
            ],
            'faq_section' => [
                'title' => '常見問題',
                'see_more_label' => '查看更多',
                'see_more_url' => '/faq',
                'items' => [
                    [
                        'question' => '優惠卷是什麼？',
                        'answer' => '常見問題答案',
                        'images' => [
                            'https://example.com/faq-1.jpg',
                            'https://example.com/faq-2.jpg',
                        ],
                    ],
                ],
            ],
        ];

        $response = $this->from(route('admin.page.collaboration.edit'))
            ->put(route('admin.page.collaboration.update'), $payload);

        $response->assertRedirect(route('admin.page.collaboration.edit'));
        $response->assertSessionHas('success');

        $layout = SitePageLayout::query()->where('page_key', 'collaboration')->first();
        $this->assertNotNull($layout);

        $settings = $layout->collaboration_settings;
        $this->assertIsArray($settings);
        $this->assertSame('XBirds', $settings['hero']['heading_line1'] ?? null);
        $this->assertSame('https://example.com/hero.jpg', $settings['hero']['image_path'] ?? null);
        $this->assertSame('廣告投放', $settings['collaboration_tabs'][0]['label'] ?? null);
        $this->assertSame('彈出式廣告', $settings['collaboration_tabs'][0]['items'][0]['title'] ?? null);
        $this->assertSame('https://example.com/contact', $settings['collaboration_tabs'][0]['items'][0]['contact_url'] ?? null);
        $this->assertSame('https://example.com/merchant-info', $settings['merchant_section']['cta_url'] ?? null);
        $this->assertSame('優惠卷是什麼？', $settings['faq_section']['items'][0]['question'] ?? null);
        $this->assertCount(2, $settings['faq_section']['items'][0]['images'] ?? []);
    }

    public function test_home_banner_update_does_not_change_notification_settings(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('home');
        SitePageLayout::query()->where('page_key', 'home')->update([
            'notification_bar_enabled' => true,
            'notification_slides' => [['html' => '<strong>Keep me</strong>']],
        ]);

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'notification_bar_enabled' => '0',
            'notification_slides' => [['html' => '<em>Should be ignored</em>']],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $this->assertTrue($layout->notification_bar_enabled);
        $this->assertStringContainsString('Keep me', $layout->notification_slides[0]['html'] ?? '');
        $this->assertStringNotContainsString('ignored', $layout->notification_slides[0]['html'] ?? '');
    }

    public function test_home_banner_update_only_touching_desktop_preserves_tablet_path(): void
    {
        $this->actingAsSuperAdmin();

        $layout = SitePageLayout::forPageKey('home');
        $layout->top_banner_tablet_image_path = 'site_page_banners/keep-tablet.webp';
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'current_top_banner_image_desktop' => '',
            'current_top_banner_image_tablet' => 'site_page_banners/keep-tablet.webp',
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout->refresh();
        $this->assertSame('site_page_banners/keep-tablet.webp', $layout->top_banner_tablet_image_path);
    }

    public function test_unknown_notification_page_key_returns_404(): void
    {
        $this->actingAsSuperAdmin();

        $this->get(route('admin.page.notifications.edit', ['pageKey' => 'nonexistent']))->assertNotFound();
    }

    public function test_home_hero_slides_persist(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('home');

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'hero_slides' => [
                array_merge($this->emptyHeroSlideFormRow(), [
                    'image_desktop' => 'https://example.com/d.jpg',
                    'image_tablet' => 'https://example.com/t.jpg',
                    'image_mobile' => 'https://example.com/m.jpg',
                    'link_url' => 'https://example.com/promo',
                    'link_new_tab' => '1',
                    'alt' => 'Promo',
                ]),
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $this->assertNotNull($layout);
        $slides = $layout->hero_slides;
        $this->assertIsArray($slides);
        $this->assertCount(1, $slides);
        $this->assertSame('https://example.com/d.jpg', $slides[0]['image_desktop']);
        $this->assertSame('https://example.com/t.jpg', $slides[0]['image_tablet']);
        $this->assertSame('https://example.com/m.jpg', $slides[0]['image_mobile']);
        $this->assertSame('https://example.com/promo', $slides[0]['link_url']);
        $this->assertTrue($slides[0]['link_new_tab']);
        $this->assertSame('Promo', $slides[0]['alt']);
    }

    public function test_home_banner_update_without_hero_slides_payload_preserves_hero_slides(): void
    {
        $this->actingAsSuperAdmin();

        $layout = SitePageLayout::forPageKey('home');
        $layout->hero_slides = [
            [
                'image_desktop' => 'https://example.com/keep.jpg',
                'image_tablet' => null,
                'image_mobile' => null,
                'link_url' => null,
                'link_new_tab' => false,
                'alt' => 'Keep',
            ],
        ];
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'current_top_banner_image_desktop' => 'https://example.com/ad.jpg',
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout->refresh();
        $this->assertCount(1, $layout->hero_slides);
        $this->assertSame('https://example.com/keep.jpg', $layout->hero_slides[0]['image_desktop']);
        $this->assertSame('https://example.com/ad.jpg', $layout->top_banner_image_path);
    }

    public function test_home_hero_slide_removal_deletes_orphan_local_file(): void
    {
        $this->actingAsSuperAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('hero/banner.webp', 'fake');

        $layout = SitePageLayout::forPageKey('home');
        $layout->hero_slides = [
            [
                'image_desktop' => 'hero/banner.webp',
                'image_tablet' => null,
                'image_mobile' => null,
                'link_url' => null,
                'link_new_tab' => false,
                'alt' => null,
            ],
        ];
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'hero_slides' => [
                array_merge($this->emptyHeroSlideFormRow(), [
                    'image_desktop' => 'https://example.com/new.jpg',
                ]),
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $this->assertFalse(Storage::disk('public')->exists('hero/banner.webp'));
    }

    public function test_home_category_carousel_persists(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('home');

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'home_category_carousel' => [
                'title' => 'Category title',
                'subtitle' => 'Category subtitle',
                'items' => [
                    [
                        'image' => 'https://example.com/card.jpg',
                        'overlay_text' => "Line one\nLine two",
                        'link_url' => '/vending',
                        'link_new_tab' => '1',
                    ],
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $this->assertNotNull($layout);
        $block = $layout->home_category_carousel;
        $this->assertIsArray($block);
        $this->assertSame('Category title', $block['title']);
        $this->assertSame('Category subtitle', $block['subtitle']);
        $this->assertCount(1, $block['items']);
        $this->assertSame('https://example.com/card.jpg', $block['items'][0]['image']);
        $this->assertSame("Line one\nLine two", $block['items'][0]['overlay_text']);
        $this->assertSame('/vending', $block['items'][0]['link_url']);
        $this->assertTrue($block['items'][0]['link_new_tab']);
    }

    public function test_home_category_carousel_drops_items_without_image(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('home');

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'home_category_carousel' => [
                'title' => '',
                'subtitle' => '',
                'items' => [
                    [
                        'image' => '',
                        'overlay_text' => 'No image',
                        'link_url' => '',
                    ],
                    [
                        'image' => 'https://example.com/keep.webp',
                        'overlay_text' => 'OK',
                        'link_url' => '',
                    ],
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $this->assertNotNull($layout);
        $items = $layout->home_category_carousel['items'] ?? [];
        $this->assertCount(1, $items);
        $this->assertSame('https://example.com/keep.webp', $items[0]['image']);
    }

    public function test_home_category_carousel_image_replace_deletes_orphan_local_file(): void
    {
        $this->actingAsSuperAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('category/card.webp', 'fake');

        $layout = SitePageLayout::forPageKey('home');
        $layout->home_category_carousel = [
            'title' => '',
            'subtitle' => '',
            'items' => [
                [
                    'image' => 'category/card.webp',
                    'overlay_text' => null,
                    'link_url' => null,
                    'link_new_tab' => false,
                ],
            ],
        ];
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'home_category_carousel' => [
                'title' => '',
                'subtitle' => '',
                'items' => [
                    [
                        'image' => 'https://example.com/new.webp',
                        'overlay_text' => '',
                        'link_url' => '',
                    ],
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $this->assertFalse(Storage::disk('public')->exists('category/card.webp'));
    }

    public function test_home_banner_update_without_category_carousel_payload_preserves_category_carousel(): void
    {
        $this->actingAsSuperAdmin();

        $layout = SitePageLayout::forPageKey('home');
        $layout->home_category_carousel = [
            'title' => 'Keep title',
            'subtitle' => '',
            'items' => [
                [
                    'image' => 'https://example.com/keep-card.jpg',
                    'overlay_text' => 'Label',
                    'link_url' => null,
                    'link_new_tab' => false,
                ],
            ],
        ];
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'current_top_banner_image_desktop' => 'https://example.com/ad.jpg',
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout->refresh();
        $this->assertSame('Keep title', $layout->home_category_carousel['title'] ?? null);
        $this->assertCount(1, $layout->home_category_carousel['items'] ?? []);
        $this->assertSame('https://example.com/keep-card.jpg', $layout->home_category_carousel['items'][0]['image']);
        $this->assertSame('https://example.com/ad.jpg', $layout->top_banner_image_path);
    }

    public function test_home_settings_persist(): void
    {
        $this->actingAsSuperAdmin();

        SitePageLayout::forPageKey('home');
        $landing = \App\Models\PromotionLandingPage::factory()->published()->create();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'featured_promos_section' => [
                'title' => '精選優惠 CMS',
                'subtitle' => 'Custom subtitle',
                'items' => [
                    ['promotion_landing_page_id' => $landing->id, 'sort_order' => 1],
                ],
            ],
            'coupons_section' => [
                'title' => '優惠劵 CMS',
                'subtitle' => 'Coupon subtitle',
                'see_more_label' => 'See all',
                'see_more_url' => '/coupons',
            ],
            'features_section' => [
                'title' => 'xBirds 特色 CMS',
                'subtitle' => 'Features subtitle',
                'items' => [
                    ['image' => 'https://example.com/f1.jpg', 'label' => 'Feature one'],
                    ['image' => null, 'label' => 'Feature two'],
                    ['image' => null, 'label' => 'Feature three'],
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout = SitePageLayout::query()->where('page_key', 'home')->first();
        $settings = $layout->home_settings;

        $this->assertSame('精選優惠 CMS', $settings['featured_promos_section']['title'] ?? null);
        $this->assertSame($landing->id, $settings['featured_promos_section']['items'][0]['promotion_landing_page_id'] ?? null);
        $this->assertSame('優惠劵 CMS', $settings['coupons_section']['title'] ?? null);
        $this->assertSame('Feature one', $settings['features_section']['items'][0]['label'] ?? null);
    }

    public function test_home_banner_update_without_home_settings_preserves_home_settings(): void
    {
        $this->actingAsSuperAdmin();

        $layout = SitePageLayout::forPageKey('home');
        $layout->home_settings = [
            'coupons_section' => [
                'title' => 'Keep coupons title',
                'subtitle' => 'Keep subtitle',
                'see_more_label' => '查看更多',
                'see_more_url' => '/coupons',
            ],
        ];
        $layout->save();

        $response = $this->from(route('admin.page.home.edit'))->put(route('admin.page.home.update'), $this->homeBannerPayload([
            'current_top_banner_image_desktop' => 'https://example.com/ad.jpg',
        ]));

        $response->assertRedirect(route('admin.page.home.edit'));
        $layout->refresh();
        $this->assertSame('Keep coupons title', $layout->home_settings['coupons_section']['title'] ?? null);
        $this->assertSame('https://example.com/ad.jpg', $layout->top_banner_image_path);
    }
}
