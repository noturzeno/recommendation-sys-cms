<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\Shop;
use App\Models\ShopPromotion;
use App\Models\SimpleCoupon;
use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\CategoryFilterOptionsTableSeeder;
use Database\Seeders\CategoryGroupsTableSeeder;
use Database\Seeders\CategoriesTableSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(CategoriesTableSeeder::class);
        $this->seed(CategoryGroupsTableSeeder::class);
        $this->seed(CategoryFilterOptionsTableSeeder::class);
    }

    public function test_meta_returns_three_tabs_placeholder_and_filters(): void
    {
        $response = $this->getJson('/api/search/meta');

        $response->assertOk();
        $response->assertJsonPath('search_placeholder', '探索機種 / 優惠/ 資訊');
        $response->assertJsonCount(3, 'tabs');
        $response->assertJsonPath('tabs.0.key', 'shops');
        $response->assertJsonPath('tabs.0.label_tc', '機/商戶');
        $response->assertJsonPath('sort_options.0.label', '最受歡迎');
        $response->assertJsonPath('ad_placements.inline_banner', 'search_result_inline_banner');

        $shopsFilters = $response->json('filters.shops.groups');
        $this->assertNotEmpty($shopsFilters);
        $this->assertSame('地點', $shopsFilters[0]['label_tc']);

        $offersFilters = $response->json('filters.offers');
        $this->assertNotEmpty($offersFilters['machine_types']);
        $this->assertSame('自動售賣機', $offersFilters['machine_types'][0]['label_tc']);
        $this->assertCount(2, $offersFilters['groups']);
    }

    public function test_shops_respects_sort_and_filters(): void
    {
        $root = Category::query()->where('label', 'Indoor Play Area')->firstOrFail();
        $child = Category::factory()->create([
            'parent_id' => $root->id,
            'is_active' => true,
        ]);

        Shop::factory()->create([
            'category_id' => $child->id,
            'label' => 'Alpha Shop',
            'is_active' => true,
            'listing_sort_order' => 5,
        ]);
        Shop::factory()->create([
            'category_id' => $child->id,
            'label' => 'Beta Shop',
            'is_active' => true,
            'listing_sort_order' => 50,
        ]);

        $response = $this->getJson('/api/search/shops?root_category_id='.$root->id.'&sort=popular');
        $response->assertOk();
        $labels = collect($response->json('data'))->pluck('title')->all();
        $this->assertSame('Beta Shop', $labels[0] ?? null);
    }

    public function test_shops_returns_empty_state_when_no_matches(): void
    {
        SitePageLayout::forPageKey('search_result')->update([
            'search_result_settings' => array_merge(
                SitePageLayout::defaultSearchResultSettings(),
                ['empty_title' => 'No matches', 'empty_subtitle' => 'Try again']
            ),
        ]);

        $response = $this->getJson('/api/search/shops?search=zzzz-no-match');
        $response->assertOk();
        $response->assertJsonPath('empty_state.title', 'No matches');
        $response->assertJsonPath('empty_state.subtitle', 'Try again');
    }

    public function test_offers_returns_three_sections(): void
    {
        $root = Category::query()->where('label', 'Indoor Play Area')->firstOrFail();
        $shop = Shop::factory()->create([
            'category_id' => $root->id,
            'is_active' => true,
        ]);
        ShopPromotion::query()->create([
            'shop_id' => $shop->id,
            'title' => 'Featured deal',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        SimpleCoupon::query()->create([
            'title' => 'Test coupon',
            'slug' => 'test-coupon',
            'content_html' => '<p>Save</p>',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
            'cta_type' => SimpleCoupon::CTA_CLAIM,
            'sort_order' => 1,
        ]);

        $response = $this->getJson('/api/search/offers');
        $response->assertOk();
        $response->assertJsonPath('featured_promos_section.title', '精選優惠');
        $response->assertJsonPath('coupons_section.title', '優惠卷');
        $response->assertJsonPath('latest_promos_section.title', '雀數推介');
        $this->assertNotEmpty($response->json('featured_promos_section.items'));
        $this->assertNotEmpty($response->json('coupons_section.items'));
    }

    public function test_info_returns_guide_and_info_sections(): void
    {
        BlogPost::factory()->create([
            'status' => BlogPost::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
            'title_en' => 'Guide post',
            'title_tc' => '攻略文章',
        ]);

        $response = $this->getJson('/api/search/info');
        $response->assertOk();
        $response->assertJsonPath('guide_section.title', 'xBirds 專屬攻略');
        $response->assertJsonPath('info_section.title', 'xBirds 情報區');
        $this->assertNotEmpty($response->json('guide_section.items'));
    }

    public function test_filter_option_returns_tc_label(): void
    {
        $root = Category::query()->where('label', 'Indoor Play Area')->firstOrFail();
        $group = CategoryGroup::query()->where('category_id', $root->id)->where('label', 'Location')->firstOrFail();
        $option = CategoryFilterOption::query()->where('group_id', $group->id)->where('label', 'Tsim Sha Tsui')->firstOrFail();

        $this->assertSame('尖沙嘴', $option->label_tc);

        $response = $this->getJson('/api/search/meta');
        $locationGroup = collect($response->json('filters.shops.groups'))
            ->firstWhere('label', 'Location');
        $this->assertNotNull($locationGroup);
        $tsimOption = collect($locationGroup['options'])->firstWhere('id', $option->id);
        $this->assertSame('尖沙嘴', $tsimOption['label_tc'] ?? null);
    }
}
