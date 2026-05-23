<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Shop;
use App\Models\ShopGallery;
use App\Models\ShopProduct;
use App\Models\ShopReview;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsSuperAdmin(): User
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->admin()->create();
        $user->assignRole('super-admin');
        $this->actingAs($user);

        return $user;
    }

    public function test_super_admin_can_create_shop_with_listing_card_fields(): void
    {
        $this->actingAsSuperAdmin();
        $category = Category::factory()->create(['is_active' => true]);

        $response = $this->post(route('admin.shops.store'), [
            'category_id' => $category->id,
            'label' => 'Taobin 泰式手搖飲品',
            'slug' => 'taobin-drinks',
            'card_badge' => '【快閃活動】',
            'promo_highlight' => '9 折起優惠',
            'promo_highlight_2' => '免費送優惠券',
            'listing_sort_order' => 25,
            'is_active' => true,
            'is_recommended' => true,
        ]);

        $response->assertRedirect(route('admin.shops.index'));
        $this->assertDatabaseHas('shops', [
            'label' => 'Taobin 泰式手搖飲品',
            'slug' => 'taobin-drinks',
            'card_badge' => '【快閃活動】',
            'promo_highlight' => '9 折起優惠',
            'promo_highlight_2' => '免費送優惠券',
            'listing_sort_order' => 25,
            'is_recommended' => true,
        ]);
    }

    public function test_super_admin_can_update_shop_listing_card_fields(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create([
            'card_badge' => null,
            'listing_sort_order' => 0,
        ]);

        $response = $this->put(route('admin.shops.update', $shop), [
            'category_id' => $shop->category_id,
            'label' => $shop->label,
            'card_badge' => '小商戶 大創業',
            'promo_highlight' => '9 折起優惠',
            'listing_sort_order' => 10,
            'is_active' => true,
            'is_recommended' => false,
        ]);

        $response->assertRedirect(route('admin.shops.show', $shop));
        $shop->refresh();
        $this->assertSame('小商戶 大創業', $shop->card_badge);
        $this->assertSame('9 折起優惠', $shop->promo_highlight);
        $this->assertSame(10, $shop->listing_sort_order);
    }

    public function test_shops_datatables_returns_listing_card_columns(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create([
            'label' => 'Grid Shop',
            'card_badge' => '【美食】',
            'promo_highlight' => '9 折起優惠',
            'listing_sort_order' => 99,
            'is_recommended' => true,
        ]);

        $response = $this->getJson(route('admin.shops.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Grid Shop'],
        ]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.0.label', 'Grid Shop');
        $response->assertJsonPath('data.0.card_badge', '【美食】');
        $response->assertJsonPath('data.0.listing_sort_order', 99);
        $response->assertJsonPath('data.0.is_recommended', true);
        $this->assertStringContainsString('9 折起優惠', $response->json('data.0.promo_highlights'));
    }

    public function test_shops_datatables_filters_by_recommended(): void
    {
        $this->actingAsSuperAdmin();
        Shop::factory()->create(['label' => 'Recommended Shop', 'is_recommended' => true]);
        Shop::factory()->create(['label' => 'Regular Shop', 'is_recommended' => false]);

        $response = $this->getJson(route('admin.shops.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 50,
            'is_recommended' => '1',
        ]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $labels = collect($response->json('data'))->pluck('label')->all();
        $this->assertContains('Recommended Shop', $labels);
        $this->assertNotContains('Regular Shop', $labels);
    }

    public function test_super_admin_can_create_shop_with_sponsorship_fields(): void
    {
        $this->actingAsSuperAdmin();
        $category = Category::factory()->create(['is_active' => true]);

        $response = $this->post(route('admin.shops.store'), [
            'category_id' => $category->id,
            'label' => 'Sponsored Shop',
            'is_active' => true,
            'is_sponsored' => true,
            'sponsorship_sort_order' => 50,
        ]);

        $response->assertRedirect(route('admin.shops.index'));
        $this->assertDatabaseHas('shops', [
            'label' => 'Sponsored Shop',
            'is_sponsored' => true,
            'sponsorship_sort_order' => 50,
        ]);
    }

    public function test_shops_datatables_filters_by_sponsored(): void
    {
        $this->actingAsSuperAdmin();
        Shop::factory()->create(['label' => 'Sponsored Shop', 'is_sponsored' => true]);
        Shop::factory()->create(['label' => 'Regular Shop', 'is_sponsored' => false]);

        $response = $this->getJson(route('admin.shops.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 50,
            'is_sponsored' => '1',
        ]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $labels = collect($response->json('data'))->pluck('label')->all();
        $this->assertContains('Sponsored Shop', $labels);
        $this->assertNotContains('Regular Shop', $labels);
        $response->assertJsonPath('data.0.is_sponsored', true);
    }

    public function test_super_admin_can_reorder_gallery_images_on_update(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create();
        $first = ShopGallery::factory()->create(['shop_id' => $shop->id, 'sort_order' => 0]);
        $second = ShopGallery::factory()->create(['shop_id' => $shop->id, 'sort_order' => 1]);

        $this->put(route('admin.shops.update', $shop), [
            'category_id' => $shop->category_id,
            'label' => $shop->label,
            'is_active' => true,
            'is_recommended' => false,
            'gallery_order' => [$second->id, $first->id],
        ])->assertRedirect(route('admin.shops.show', $shop));

        $this->assertSame(0, $second->fresh()->sort_order);
        $this->assertSame(1, $first->fresh()->sort_order);
    }

    public function test_super_admin_can_deactivate_shop_product(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create(['slug' => 'product-active-shop', 'is_active' => true]);
        $product = ShopProduct::query()->create([
            'shop_id' => $shop->id,
            'name' => 'Hidden ticket',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->put(route('admin.shops.update', $shop), [
            'category_id' => $shop->category_id,
            'label' => $shop->label,
            'is_active' => true,
            'is_recommended' => false,
            'products' => [[
                'id' => $product->id,
                'name' => 'Hidden ticket',
                'is_active' => '0',
            ]],
        ])->assertRedirect(route('admin.shops.show', $shop));

        $this->assertFalse($product->fresh()->is_active);
        $this->getJson('/api/shops/product-active-shop')
            ->assertOk()
            ->assertJsonPath('data.products_tab.products', []);
    }

    public function test_review_moderation_recalculates_shop_rating_average(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create(['rating_avg' => 1]);
        $review = ShopReview::factory()->create([
            'shop_id' => $shop->id,
            'rating' => 5,
            'status' => ShopReview::STATUS_PENDING,
        ]);

        $this->put(route('admin.shops.reviews.update', [$shop, $review]), [
            'status' => ShopReview::STATUS_APPROVED,
        ])->assertRedirect(route('admin.shops.reviews.index', $shop));

        $this->assertSame(5.0, (float) $shop->fresh()->rating_avg);
    }
}
