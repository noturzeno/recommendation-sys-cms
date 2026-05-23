<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CategoryTopRanking;
use App\Models\ClickTracking;
use App\Models\PromotionLandingPage;
use App\Models\Region;
use App\Models\Shop;
use App\Models\SimpleCoupon;
use App\Models\SitePageLayout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_api_returns_figma_default_section_copy(): void
    {
        SitePageLayout::forPageKey('home');

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('category_carousel.title', '想搵乜好機？');
        $response->assertJsonPath('featured_promos_section.title', '精選優惠');
        $response->assertJsonPath('coupons_section.title', '優惠劵');
        $response->assertJsonPath('top_ranking_section.title', '至 Top 排行榜');
        $response->assertJsonPath('info_section.title', 'xBirds 情報區');
        $response->assertJsonPath('latest_promos_section.title', '更多著數 🤩 機不可失！');
        $response->assertJsonPath('guide_section.title', 'xBirds 專屬攻略');
        $response->assertJsonPath('popular_locations_section.title', '人氣機地 🤩 等你發掘！');
        $response->assertJsonPath('features_section.title', 'xBirds 特色');
        $response->assertJsonPath('features_section.items.0.label', '搜羅特色好「機」');
    }

    public function test_home_api_resolves_curated_promotion_landings(): void
    {
        $layout = SitePageLayout::forPageKey('home');
        $published = PromotionLandingPage::factory()->published()->create([
            'slug' => 'summer-deals',
            'title' => 'Summer Deals',
            'card_image_url' => 'https://cdn.example/card.jpg',
        ]);
        PromotionLandingPage::factory()->create([
            'slug' => 'draft-only',
            'title' => 'Draft Only',
        ]);

        $layout->home_settings = [
            'featured_promos_section' => [
                'title' => '精選優惠',
                'subtitle' => 'Hot picks',
                'items' => [
                    ['promotion_landing_page_id' => $published->id, 'sort_order' => 1],
                ],
            ],
        ];
        $layout->save();

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('featured_promos_section.items.0.slug', 'summer-deals');
        $response->assertJsonPath('featured_promos_section.items.0.card_image_url', 'https://cdn.example/card.jpg');
        $response->assertJsonPath('featured_promos_section.items.0.url', '/promotions/summer-deals');
        $this->assertCount(1, $response->json('featured_promos_section.items'));
    }

    public function test_home_api_includes_coupons_and_ad_placement_keys(): void
    {
        SimpleCoupon::query()->create([
            'title' => 'Home coupon',
            'slug' => 'home-coupon',
            'content_html' => '<p>Save</p>',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
            'expires_at' => now()->addWeek(),
            'cta_type' => SimpleCoupon::CTA_CLAIM,
            'sort_order' => 1,
        ]);

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('coupons_section.items.0.slug', 'home-coupon');
        $response->assertJsonPath('ad_placements.primary', 'homepage_primary');
        $response->assertJsonPath('ad_placements.inline_1', 'homepage_inline_banner_1');
        $response->assertJsonPath('ad_placements.sidebar_floating', 'homepage_sidebar_floating');
    }

    public function test_home_api_top_ranking_uses_manual_override_when_present(): void
    {
        $category = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
            'label' => 'Play',
        ]);
        $manualShop = Shop::factory()->create([
            'category_id' => $category->id,
            'label' => 'Manual Top Shop',
            'is_active' => true,
        ]);
        $viewedShop = Shop::factory()->create([
            'category_id' => $category->id,
            'label' => 'Most Viewed Shop',
            'is_active' => true,
        ]);

        CategoryTopRanking::query()->create([
            'category_id' => $category->id,
            'shop_id' => $manualShop->id,
            'sort_order' => 1,
        ]);

        ClickTracking::query()->create([
            'event_type' => 'shop_view',
            'element_type' => 'shop_detail',
            'element_id' => $viewedShop->id,
            'element_name' => $viewedShop->label,
            'page_url' => 'https://example.com/shops/'.$viewedShop->slug,
            'clicked_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('top_ranking_section.categories.0.label', 'Play');
        $response->assertJsonPath('top_ranking_section.categories.0.shops.0.title', 'Manual Top Shop');
        $response->assertJsonPath('top_ranking_section.categories.0.shops.0.rank', 1);
    }

    public function test_home_api_top_ranking_falls_back_to_shop_views(): void
    {
        $category = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
            'label' => 'Food',
        ]);
        $topShop = Shop::factory()->create([
            'category_id' => $category->id,
            'label' => 'Popular Food Shop',
            'is_active' => true,
        ]);
        $otherShop = Shop::factory()->create([
            'category_id' => $category->id,
            'label' => 'Less Popular Shop',
            'is_active' => true,
        ]);

        foreach (range(1, 3) as $_) {
            ClickTracking::query()->create([
                'event_type' => 'shop_view',
                'element_type' => 'shop_detail',
                'element_id' => $topShop->id,
                'element_name' => $topShop->label,
                'page_url' => 'https://example.com/shops/'.$topShop->slug,
                'clicked_at' => now()->subDay(),
            ]);
        }
        ClickTracking::query()->create([
            'event_type' => 'shop_view',
            'element_type' => 'shop_detail',
            'element_id' => $otherShop->id,
            'element_name' => $otherShop->label,
            'page_url' => 'https://example.com/shops/'.$otherShop->slug,
            'clicked_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('top_ranking_section.categories.0.shops.0.title', 'Popular Food Shop');
    }

    public function test_home_api_resolves_popular_locations_by_region(): void
    {
        $layout = SitePageLayout::forPageKey('home');
        $region = Region::query()->create([
            'name' => 'Kowloon',
            'slug' => 'kowloon',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $shop = Shop::factory()->create([
            'label' => 'Kowloon Pick',
            'is_active' => true,
        ]);

        $layout->home_settings = array_merge(SitePageLayout::defaultHomeSettings(), [
            'popular_locations_section' => [
                'title' => '人氣機地 🤩 等你發掘！',
                'subtitle' => 'Explore',
                'regions' => [
                    [
                        'region_id' => $region->id,
                        'is_visible' => true,
                        'sort_order' => 0,
                        'label_override' => null,
                    ],
                ],
                'shops_by_region' => [
                    (string) $region->id => [
                        ['shop_id' => $shop->id, 'sort_order' => 1],
                    ],
                ],
            ],
        ]);
        $layout->save();

        $response = $this->getJson('/api/home');

        $response->assertOk();
        $response->assertJsonPath('popular_locations_section.regions.0.id', $region->id);
        $response->assertJsonPath('popular_locations_section.cards_by_region.'.$region->id.'.0.title', 'Kowloon Pick');
    }

    public function test_promotion_landing_public_api_returns_published_page(): void
    {
        PromotionLandingPage::factory()->published()->create([
            'slug' => 'public-promo',
            'title' => 'Public Promo',
            'card_image_url' => 'https://cdn.example/card.jpg',
            'blocks' => [
                ['type' => 'hero', 'title' => 'Hero headline'],
            ],
        ]);

        $response = $this->getJson('/api/promotion-landings/public-promo');

        $response->assertOk();
        $response->assertJsonPath('slug', 'public-promo');
        $response->assertJsonPath('card_image_url', 'https://cdn.example/card.jpg');
        $response->assertJsonPath('blocks.0.title', 'Hero headline');
    }

    public function test_promotion_landing_public_api_returns_404_for_draft(): void
    {
        PromotionLandingPage::factory()->create(['slug' => 'draft-promo']);

        $this->getJson('/api/promotion-landings/draft-promo')->assertNotFound();
    }
}
