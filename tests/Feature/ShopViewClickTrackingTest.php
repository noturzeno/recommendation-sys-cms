<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ClickTracking;
use App\Models\Shop;
use App\Services\ClickTrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class ShopViewClickTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_view_endpoint_records_click_event(): void
    {
        $shop = Shop::factory()->create(['is_active' => true]);
        $category = Category::factory()->create(['is_active' => true]);

        $response = $this->postJson('/api/click-tracking/shop-view', [
            'shop_id' => $shop->id,
            'category_id' => $category->id,
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);

        $this->assertDatabaseHas('click_trackings', [
            'event_type' => 'shop_view',
            'element_type' => 'shop_detail',
            'element_id' => $shop->id,
        ]);
    }

    public function test_shop_view_endpoint_validates_shop_id(): void
    {
        $response = $this->postJson('/api/click-tracking/shop-view', []);

        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
    }

    public function test_get_shop_view_counts_returns_expected_ranking(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $popular = Shop::factory()->create(['category_id' => $category->id, 'is_active' => true]);
        $other = Shop::factory()->create(['category_id' => $category->id, 'is_active' => true]);

        $service = app(ClickTrackingService::class);
        $request = Request::create('/api/click-tracking/shop-view', 'POST');

        $service->recordShopView($request, $popular->id, $category->id);
        $service->recordShopView($request, $popular->id, $category->id);
        $service->recordShopView($request, $other->id, $category->id);

        $counts = $service->getShopViewCounts(30, $category->id);

        $this->assertSame($popular->id, (int) $counts->first()->shop_id);
        $this->assertSame(2, (int) $counts->first()->view_count);
    }

    public function test_old_shop_views_outside_window_are_excluded(): void
    {
        $shop = Shop::factory()->create(['is_active' => true]);

        ClickTracking::query()->create([
            'event_type' => 'shop_view',
            'element_type' => 'shop_detail',
            'element_id' => $shop->id,
            'element_name' => $shop->label,
            'page_url' => 'https://example.com/shops/'.$shop->slug,
            'clicked_at' => now()->subDays(45),
        ]);

        $counts = app(ClickTrackingService::class)->getShopViewCounts(30);

        $this->assertTrue($counts->isEmpty());
    }
}
