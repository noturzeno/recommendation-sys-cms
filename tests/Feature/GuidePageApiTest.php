<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\ShopPromotion;
use App\Models\SitePageLayout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuidePageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guide_api_returns_hero_and_featured_promotions(): void
    {
        $layout = SitePageLayout::forPageKey('guide');
        $layout->top_banner_alt_text = 'xBirds 專屬攻略';
        $layout->guide_settings = [
            'featured_promos_section' => [
                'title' => '精選優惠',
                'subtitle' => 'Hot deals',
                'see_more_label' => '查看更多',
                'see_more_url' => '/coupons',
            ],
        ];
        $layout->save();

        $shop = Shop::factory()->create(['is_active' => true, 'label' => 'Promo Shop']);
        ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Summer Sale',
            'banner_url' => 'https://cdn.example/banner.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Expired Promo',
            'is_active' => true,
            'expiry_date' => now()->subDay(),
        ]);
        ShopPromotion::factory()->create([
            'shop_id' => Shop::factory()->create(['is_active' => false])->id,
            'title' => 'Inactive Shop Promo',
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/guide');

        $response->assertOk();
        $response->assertJsonPath('hero.title', 'xBirds 專屬攻略');
        $response->assertJsonPath('featured_promos_section.title', '精選優惠');
        $response->assertJsonPath('featured_promotions.0.title', 'Summer Sale');
        $response->assertJsonPath('featured_promotions.0.shop.label', 'Promo Shop');
        $response->assertJsonPath('ad_placements.inline', 'guide_inline_banner');
        $this->assertCount(1, $response->json('featured_promotions'));
    }
}
