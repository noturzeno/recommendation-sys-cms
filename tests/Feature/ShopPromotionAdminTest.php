<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\ShopPromotion;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShopPromotionAdminTest extends TestCase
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

    public function test_super_admin_can_view_shop_promotions_page(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create();

        $response = $this->get(route('admin.shops.promotions.index', $shop));

        $response->assertOk();
        $response->assertSee('Add promotion');
    }

    public function test_super_admin_can_create_shop_promotion(): void
    {
        Storage::fake('public');
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create();

        $response = $this->post(route('admin.shops.promotions.store', $shop), [
            'title' => 'PayMe Discount',
            'description' => 'Save 20% with PayMe',
            'cta_url' => 'https://example.com/payme',
            'banner_url' => 'https://example.com/banner.jpg',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.shops.promotions.index', $shop));
        $this->assertDatabaseHas('shop_promotions', [
            'shop_id' => $shop->id,
            'title' => 'PayMe Discount',
            'description' => 'Save 20% with PayMe',
            'cta_url' => 'https://example.com/payme',
            'banner_url' => 'https://example.com/banner.jpg',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_upload_promotion_banner_image(): void
    {
        Storage::fake('public');
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create();

        $response = $this->post(route('admin.shops.promotions.store', $shop), [
            'title' => 'Banner Promo',
            'banner_image' => UploadedFile::fake()->image('promo.jpg'),
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.shops.promotions.index', $shop));
        $promotion = ShopPromotion::query()->where('shop_id', $shop->id)->firstOrFail();
        $this->assertNotNull($promotion->banner_url);
        $this->assertFalse(str_starts_with($promotion->banner_url, 'http'));
        Storage::disk('public')->assertExists($promotion->banner_url);
    }

    public function test_super_admin_can_update_and_delete_shop_promotion(): void
    {
        $this->actingAsSuperAdmin();
        $shop = Shop::factory()->create();
        $promotion = ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Old title',
            'sort_order' => 1,
        ]);

        $this->put(route('admin.shops.promotions.update', [$shop, $promotion]), [
            'title' => 'Updated title',
            'sort_order' => 10,
            'is_active' => false,
        ])->assertRedirect(route('admin.shops.promotions.index', $shop));

        $promotion->refresh();
        $this->assertSame('Updated title', $promotion->title);
        $this->assertSame(10, $promotion->sort_order);
        $this->assertFalse($promotion->is_active);

        $this->delete(route('admin.shops.promotions.destroy', [$shop, $promotion]))
            ->assertRedirect(route('admin.shops.promotions.index', $shop));

        $this->assertDatabaseMissing('shop_promotions', ['id' => $promotion->id]);
    }
}
