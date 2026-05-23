<?php

namespace Tests\Feature;

use App\Models\AdPlacement;
use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\CategoryTopRanking;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\AdPlacementSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryListingPageAdminTest extends TestCase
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

    public function test_super_admin_can_view_category_listing_page_settings(): void
    {
        $this->actingAsSuperAdmin();
        $category = Category::factory()->create(['parent_id' => null, 'label' => 'Indoor Play Area']);

        $response = $this->get(route('admin.categories.listing-page.edit', $category));

        $response->assertOk();
        $response->assertSee('Hero banner');
        $response->assertSee('Featured icon carousel');
        $response->assertSee('Top ranking');
    }

    public function test_sub_category_listing_page_returns_404(): void
    {
        $this->actingAsSuperAdmin();
        $parent = Category::factory()->create(['parent_id' => null]);
        $child = Category::factory()->create(['parent_id' => $parent->id]);

        $this->get(route('admin.categories.listing-page.edit', $child))->assertNotFound();
    }

    public function test_super_admin_can_update_category_listing_page(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::factory()->create(['parent_id' => null, 'label' => 'Indoor Play Area']);
        $group = CategoryGroup::factory()->create(['category_id' => $category->id, 'label' => 'Type']);
        $option = CategoryFilterOption::factory()->create(['group_id' => $group->id, 'label' => 'Kids Play']);
        $shop = Shop::factory()->create(['category_id' => $category->id, 'label' => 'Test Shop']);

        $response = $this->put(route('admin.categories.listing-page.update', $category), [
            'listing_hero_alt_text' => '室內玩樂場',
            'clear_listing_hero_desktop' => false,
            'clear_listing_hero_tablet' => false,
            'clear_listing_hero_mobile' => false,
            'carousel' => [
                [
                    'option_id' => $option->id,
                    'is_carousel_featured' => true,
                    'carousel_sort_order' => 1,
                    'thumbnail_url' => 'https://example.com/icon.png',
                ],
            ],
            'top_rankings' => [
                ['shop_id' => $shop->id, 'sort_order' => 1],
            ],
        ]);

        $response->assertRedirect(route('admin.categories.listing-page.edit', $category));

        $category->refresh();
        $this->assertSame('室內玩樂場', $category->listing_hero_alt_text);

        $option->refresh();
        $this->assertTrue($option->is_carousel_featured);
        $this->assertSame('https://example.com/icon.png', $option->thumbnail_url);

        $this->assertDatabaseHas('category_top_rankings', [
            'category_id' => $category->id,
            'shop_id' => $shop->id,
            'sort_order' => 1,
        ]);
    }

    public function test_carousel_featured_max_fifteen_validation(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::factory()->create(['parent_id' => null]);
        $group = CategoryGroup::factory()->create(['category_id' => $category->id]);
        $options = CategoryFilterOption::factory()->count(16)->create(['group_id' => $group->id]);

        $carousel = [];
        foreach ($options as $idx => $option) {
            $carousel[] = [
                'option_id' => $option->id,
                'is_carousel_featured' => true,
                'carousel_sort_order' => $idx,
            ];
        }

        $response = $this->put(route('admin.categories.listing-page.update', $category), [
            'listing_hero_alt_text' => 'Test',
            'clear_listing_hero_desktop' => false,
            'clear_listing_hero_tablet' => false,
            'clear_listing_hero_mobile' => false,
            'carousel' => $carousel,
            'top_rankings' => [],
        ]);

        $response->assertSessionHasErrors('carousel');
    }

    public function test_search_result_ad_placements_are_seeded(): void
    {
        $this->seed(AdPlacementSeeder::class);

        $keys = [
            'search_result_sidebar',
            'search_result_leaderboard_top',
            'search_result_leaderboard_mid',
            'search_result_inline_banner',
            'search_result_footer_large',
            'search_result_footer_banner',
        ];

        foreach ($keys as $key) {
            $this->assertNotNull(AdPlacement::query()->where('key', $key)->first());
        }
    }
}
