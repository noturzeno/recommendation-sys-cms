<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Customer;
use App\Models\CustomerBlogPostFavorite;
use App\Models\CustomerShopFavorite;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerFavoritesApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function bearerForCustomer(Customer $customer): array
    {
        return ['Authorization' => 'Bearer '.$customer->createToken('test')->plainTextToken];
    }

    protected function bearerForUser(User $user): array
    {
        return ['Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken];
    }

    public function test_shops_tab_returns_only_this_customers_shop_favorites(): void
    {
        $customer = Customer::factory()->create();
        $other = Customer::factory()->create();
        $shopA = Shop::factory()->create(['label' => 'My Shop A', 'is_active' => true]);
        $shopB = Shop::factory()->create(['label' => 'Other Shop', 'is_active' => true]);

        CustomerShopFavorite::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shopA->id,
        ]);

        CustomerShopFavorite::factory()->create([
            'customer_id' => $other->id,
            'shop_id' => $shopB->id,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/favorites?tab=shops');

        $response->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonPath('tab', 'shops')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.shop.title', 'My Shop A');
    }

    public function test_blog_info_tab_filters_by_category_portal_section_info(): void
    {
        $customer = Customer::factory()->create();

        $infoCategory = BlogCategory::query()->create([
            'name_en' => 'Info Category',
            'slug' => 'info-category-'.Str::random(6),
            'portal_section' => 'info',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $guideCategory = BlogCategory::query()->create([
            'name_en' => 'Guide Category',
            'slug' => 'guide-category-'.Str::random(6),
            'portal_section' => 'guide',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $infoPost = BlogPost::factory()->create([
            'blog_category_id' => $infoCategory->id,
            'title_tc' => '情報區文章',
            'status' => BlogPost::STATUS_PUBLISHED,
        ]);

        $guidePost = BlogPost::factory()->create([
            'blog_category_id' => $guideCategory->id,
            'title_tc' => '攻略文章',
            'status' => BlogPost::STATUS_PUBLISHED,
        ]);

        CustomerBlogPostFavorite::factory()->create([
            'customer_id' => $customer->id,
            'blog_post_id' => $infoPost->id,
        ]);

        CustomerBlogPostFavorite::factory()->create([
            'customer_id' => $customer->id,
            'blog_post_id' => $guidePost->id,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/favorites?tab=blog_info');

        $response->assertSuccessful()
            ->assertJsonPath('tab', 'blog_info')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.post.title', '情報區文章')
            ->assertJsonPath('data.0.post.blog_category.portal_section', 'info');
    }

    public function test_blog_guide_tab_includes_guide_badge_fields(): void
    {
        $customer = Customer::factory()->create();

        $guideCategory = BlogCategory::query()->create([
            'name_en' => 'Guide Category',
            'slug' => 'guide-only-'.Str::random(6),
            'portal_section' => 'guide',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $guidePost = BlogPost::factory()->create([
            'blog_category_id' => $guideCategory->id,
            'title_tc' => 'xBirds 專屬攻略文章',
            'guide_badge_type' => BlogPost::GUIDE_BADGE_XBIRDS_PICK,
            'promo_highlights' => ['9 折起優惠', '免費送優惠券 (價值$100)'],
            'status' => BlogPost::STATUS_PUBLISHED,
        ]);

        CustomerBlogPostFavorite::factory()->create([
            'customer_id' => $customer->id,
            'blog_post_id' => $guidePost->id,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/favorites?tab=blog_guide');

        $response->assertSuccessful()
            ->assertJsonPath('tab', 'blog_guide')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.post.title', 'xBirds 專屬攻略文章')
            ->assertJsonPath('data.0.post.guide_badge_type', BlogPost::GUIDE_BADGE_XBIRDS_PICK)
            ->assertJsonPath('data.0.post.guide_badge_label', 'xBirds 推介')
            ->assertJsonPath('data.0.post.guide_badge_color', '#0000FF');

        $this->assertCount(2, $response->json('data.0.post.promo_highlights'));
    }

    public function test_empty_result_when_no_favorites(): void
    {
        $customer = Customer::factory()->create();

        foreach (['shops', 'blog_info', 'blog_guide'] as $tab) {
            $this->withHeaders($this->bearerForCustomer($customer))
                ->getJson("/api/customer/favorites?tab={$tab}")
                ->assertSuccessful()
                ->assertJsonPath('meta.total', 0)
                ->assertJsonPath('data', []);
        }
    }

    public function test_staff_token_cannot_access_favorites(): void
    {
        $user = User::factory()->create(['account_status' => 'active', 'is_blacklisted' => false]);

        $this->withHeaders($this->bearerForUser($user))
            ->getJson('/api/customer/favorites')
            ->assertForbidden()
            ->assertJsonPath('message', 'Customer authentication required.');
    }

    public function test_profile_nav_marks_favorites_as_implemented(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/profile');

        $navKeys = collect($response->json('data.portal_navigation'))->keyBy('key');

        $this->assertTrue($navKeys->get('favorites')['implemented']);
        $this->assertNotNull($navKeys->get('favorites')['href']);
    }
}
