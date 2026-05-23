<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\Shop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopListingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_meta_returns_tabs_and_machine_types_for_tab(): void
    {
        $root = Category::factory()->create([
            'label' => 'Exhibitions',
            'label_tc' => '展覽活動',
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
            'sort_order' => 1,
        ]);
        Category::factory()->create([
            'parent_id' => $root->id,
            'label' => 'Claw machines',
            'label_tc' => '夾公仔機',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $meta = $this->getJson('/api/shops/meta?tab_id='.$root->id);
        $meta->assertOk();
        $meta->assertJsonPath('tabs.0.label_tc', '全部');
        $meta->assertJsonFragment(['id' => $root->id, 'label_tc' => '展覽活動']);
        $meta->assertJsonPath('machine_types.0.label_tc', '夾公仔機');
        $meta->assertJsonPath('max_tabs', 10);
    }

    public function test_shop_listing_filters_by_tab_and_sub_category(): void
    {
        $root = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);
        $machineA = Category::factory()->create([
            'parent_id' => $root->id,
            'label' => 'Type A',
            'is_active' => true,
        ]);
        $machineB = Category::factory()->create([
            'parent_id' => $root->id,
            'label' => 'Type B',
            'is_active' => true,
        ]);
        $otherRoot = Category::factory()->create(['is_active' => true, 'show_in_shop_listing_tab' => true]);

        $match = Shop::factory()->create([
            'category_id' => $machineA->id,
            'label' => 'Match Shop',
            'is_active' => true,
            'listing_sort_order' => 10,
            'card_badge' => '【美食】',
            'promo_highlight' => '9 折起優惠',
        ]);
        Shop::factory()->create([
            'category_id' => $machineB->id,
            'label' => 'Other Machine Shop',
            'is_active' => true,
        ]);
        Shop::factory()->create([
            'category_id' => $otherRoot->id,
            'label' => 'Other Tab Shop',
            'is_active' => true,
        ]);

        $tabResponse = $this->getJson('/api/shops?tab_id='.$root->id);
        $tabResponse->assertOk();
        $tabLabels = collect($tabResponse->json('data'))->pluck('title')->all();
        $this->assertContains('Match Shop', $tabLabels);
        $this->assertContains('Other Machine Shop', $tabLabels);
        $this->assertNotContains('Other Tab Shop', $tabLabels);

        $subResponse = $this->getJson('/api/shops?tab_id='.$root->id.'&sub_category_id='.$machineA->id);
        $subResponse->assertOk();
        $subLabels = collect($subResponse->json('data'))->pluck('title')->all();
        $this->assertSame(['Match Shop'], $subLabels);

        $first = $subResponse->json('data.0');
        $this->assertSame('【美食】', $first['card_badge']);
        $this->assertSame(['9 折起優惠'], $first['promo_highlights']);
    }

    public function test_shop_listing_filters_by_amenity_option(): void
    {
        $root = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);
        $group = CategoryGroup::factory()->create(['category_id' => $root->id, 'is_active' => true]);
        $option = CategoryFilterOption::factory()->create([
            'group_id' => $group->id,
            'label' => 'Indoor play',
            'is_active' => true,
        ]);

        $withAmenity = Shop::factory()->create([
            'category_id' => $root->id,
            'label' => 'Amenity Shop',
            'is_active' => true,
        ]);
        $withAmenity->filterOptions()->attach($option->id, ['is_active' => true]);

        Shop::factory()->create([
            'category_id' => $root->id,
            'label' => 'Plain Shop',
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/shops?tab_id='.$root->id.'&option_ids[]='.$option->id);
        $response->assertOk();
        $labels = collect($response->json('data'))->pluck('title')->all();
        $this->assertSame(['Amenity Shop'], $labels);
    }

    public function test_page_one_returns_top_four_sponsored_then_eight_normal_shops(): void
    {
        $root = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);

        for ($i = 1; $i <= 6; $i++) {
            Shop::factory()->create([
                'category_id' => $root->id,
                'label' => 'Sponsor '.$i,
                'is_active' => true,
                'is_sponsored' => true,
                'sponsorship_sort_order' => 100 - $i,
            ]);
        }

        for ($i = 1; $i <= 10; $i++) {
            Shop::factory()->create([
                'category_id' => $root->id,
                'label' => 'Normal '.$i,
                'is_active' => true,
                'is_sponsored' => false,
                'listing_sort_order' => 100 - $i,
            ]);
        }

        $response = $this->getJson('/api/shops?tab_id='.$root->id.'&page=1&per_page=12');
        $response->assertOk();

        $data = $response->json('data');
        $this->assertCount(12, $data);
        $this->assertSame(['Sponsor 1', 'Sponsor 2', 'Sponsor 3', 'Sponsor 4'], collect($data)->take(4)->pluck('title')->all());
        $this->assertSame(['Normal 1', 'Normal 2', 'Normal 3', 'Normal 4', 'Normal 5', 'Normal 6', 'Normal 7', 'Normal 8'], collect($data)->slice(4)->pluck('title')->all());

        $sponsoredFlags = collect($data)->take(4)->pluck('is_sponsored')->unique()->all();
        $this->assertSame([true], $sponsoredFlags);
        $normalFlags = collect($data)->slice(4)->pluck('is_sponsored')->unique()->all();
        $this->assertSame([false], $normalFlags);

        $response->assertJsonPath('meta.sponsor_total', 6);
        $response->assertJsonPath('meta.normal_total', 10);
        $response->assertJsonPath('meta.sponsors_per_page', 4);
        $response->assertJsonPath('meta.normal_per_page', 8);
    }

    public function test_page_two_rotates_sponsors_and_normals(): void
    {
        $root = Category::factory()->create([
            'is_active' => true,
            'show_in_shop_listing_tab' => true,
        ]);

        for ($i = 1; $i <= 6; $i++) {
            Shop::factory()->create([
                'category_id' => $root->id,
                'label' => 'Sponsor '.$i,
                'is_active' => true,
                'is_sponsored' => true,
                'sponsorship_sort_order' => 100 - $i,
            ]);
        }

        for ($i = 1; $i <= 16; $i++) {
            Shop::factory()->create([
                'category_id' => $root->id,
                'label' => 'Normal '.$i,
                'is_active' => true,
                'is_sponsored' => false,
                'listing_sort_order' => 100 - $i,
            ]);
        }

        $response = $this->getJson('/api/shops?tab_id='.$root->id.'&page=2&per_page=12');
        $response->assertOk();

        $titles = collect($response->json('data'))->pluck('title')->all();
        $this->assertSame(['Sponsor 5', 'Sponsor 6', 'Normal 9', 'Normal 10', 'Normal 11', 'Normal 12', 'Normal 13', 'Normal 14', 'Normal 15', 'Normal 16'], $titles);
    }

    public function test_sponsored_shops_respect_tab_filter(): void
    {
        $tabA = Category::factory()->create(['is_active' => true, 'show_in_shop_listing_tab' => true]);
        $tabB = Category::factory()->create(['is_active' => true, 'show_in_shop_listing_tab' => true]);

        Shop::factory()->create([
            'category_id' => $tabA->id,
            'label' => 'Tab A Sponsor',
            'is_active' => true,
            'is_sponsored' => true,
            'sponsorship_sort_order' => 10,
        ]);
        Shop::factory()->create([
            'category_id' => $tabB->id,
            'label' => 'Tab B Sponsor',
            'is_active' => true,
            'is_sponsored' => true,
            'sponsorship_sort_order' => 10,
        ]);

        $response = $this->getJson('/api/shops?tab_id='.$tabA->id);
        $response->assertOk();
        $titles = collect($response->json('data'))->pluck('title')->all();
        $this->assertSame(['Tab A Sponsor'], $titles);
    }

    public function test_listing_without_sponsors_returns_only_normal_shops(): void
    {
        $root = Category::factory()->create(['is_active' => true, 'show_in_shop_listing_tab' => true]);

        for ($i = 1; $i <= 10; $i++) {
            Shop::factory()->create([
                'category_id' => $root->id,
                'label' => 'Normal '.$i,
                'is_active' => true,
                'listing_sort_order' => 100 - $i,
            ]);
        }

        $response = $this->getJson('/api/shops?tab_id='.$root->id.'&page=1&per_page=12');
        $response->assertOk();

        $data = $response->json('data');
        $this->assertCount(8, $data);
        $this->assertSame(['Normal 1', 'Normal 2', 'Normal 3', 'Normal 4', 'Normal 5', 'Normal 6', 'Normal 7', 'Normal 8'], collect($data)->pluck('title')->all());
        $response->assertJsonPath('meta.sponsor_total', 0);
        $response->assertJsonPath('meta.normal_total', 10);
    }
}
