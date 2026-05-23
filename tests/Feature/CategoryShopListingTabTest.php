<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\Shop;
use App\Models\User;
use App\Services\Admin\CategoryService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryShopListingTabTest extends TestCase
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

    public function test_super_admin_can_enable_shop_listing_tab_on_root_category(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->post(route('admin.categories.store'), [
            'label' => 'Exhibitions',
            'label_tc' => '展覽活動',
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'label' => 'Exhibitions',
            'label_tc' => '展覽活動',
            'show_in_shop_listing_tab' => true,
            'parent_id' => null,
        ]);
    }

    public function test_max_ten_shop_listing_tabs_validation(): void
    {
        $this->actingAsSuperAdmin();

        for ($i = 0; $i < CategoryService::MAX_SHOP_LISTING_TABS; $i++) {
            Category::query()->create([
                'label' => 'Tab '.$i,
                'sort_order' => $i,
                'is_active' => true,
                'show_in_shop_listing_tab' => true,
            ]);
        }

        $response = $this->post(route('admin.categories.store'), [
            'label' => 'Eleventh tab',
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);

        $response->assertSessionHasErrors('show_in_shop_listing_tab');
    }

    public function test_sub_category_cannot_be_listing_tab(): void
    {
        $this->actingAsSuperAdmin();
        $root = Category::factory()->create(['is_active' => true]);

        $response = $this->post(route('admin.categories.store'), [
            'parent_id' => $root->id,
            'label' => 'Machine type',
            'label_tc' => '夾公仔機',
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'label' => 'Machine type',
            'label_tc' => '夾公仔機',
            'parent_id' => $root->id,
            'show_in_shop_listing_tab' => false,
        ]);
    }
}
