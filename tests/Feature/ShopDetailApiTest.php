<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\Customer;
use App\Models\Shop;
use App\Models\ShopGallery;
use App\Models\ShopProduct;
use App\Models\ShopPromotion;
use App\Models\ShopReview;
use App\Models\SimpleCoupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopDetailApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_detail_returns_404_for_missing_or_inactive_shop(): void
    {
        Shop::factory()->create([
            'slug' => 'inactive-shop',
            'is_active' => false,
        ]);

        $this->getJson('/api/shops/missing-shop')->assertNotFound();
        $this->getJson('/api/shops/inactive-shop')->assertNotFound();
    }

    public function test_shop_detail_returns_tabs_gallery_and_tab_payloads(): void
    {
        $root = Category::factory()->create([
            'label' => 'Playgrounds',
            'label_tc' => '遊樂場',
            'is_active' => true,
        ]);
        $group = CategoryGroup::factory()->create([
            'category_id' => $root->id,
            'label' => '設施',
            'is_active' => true,
        ]);
        $facility = CategoryFilterOption::factory()->create([
            'group_id' => $group->id,
            'label' => 'Indoor play',
            'is_active' => true,
        ]);
        $serviceGroup = CategoryGroup::factory()->create([
            'category_id' => $root->id,
            'label' => '服務',
            'is_active' => true,
        ]);
        $service = CategoryFilterOption::factory()->create([
            'group_id' => $serviceGroup->id,
            'label' => 'Party room',
            'is_active' => true,
        ]);

        $shop = Shop::factory()->create([
            'category_id' => $root->id,
            'slug' => 'kiztopia',
            'label' => 'Kiztopia HK',
            'label_en' => 'Kiztopia',
            'is_active' => true,
            'rating_avg' => 4.5,
            'card_badge' => '【親子】',
            'promo_highlight' => '9 折起優惠',
            'promo_highlight_2' => '免費送優惠券',
            'description' => 'Family fun centre',
            'content_activities' => 'Large ball pit and slides',
            'address' => 'Shop 123, Mall',
            'google_map_url' => 'https://maps.example/kiztopia',
            'business_hours' => 'Mon-Sun 10:00-22:00',
            'phone' => '2345 6789',
            'content_important_info' => 'Bring socks',
            'content_details' => 'Parking available',
            'price_range_display' => '$200-$400',
        ]);
        $shop->filterOptions()->attach([
            $facility->id => ['is_active' => true],
            $service->id => ['is_active' => true],
        ]);

        ShopGallery::factory()->create([
            'shop_id' => $shop->id,
            'image_url' => 'shops/kiztopia-1.jpg',
            'sort_order' => 1,
        ]);

        ShopProduct::query()->create([
            'shop_id' => $shop->id,
            'name' => 'Weekday pass',
            'image_url' => 'shops/weekday-pass.jpg',
            'original_price' => 300,
            'promo_price' => 240,
            'cta_url' => 'https://example.com/buy',
            'stock' => 50,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Summer deal',
            'description' => 'Limited summer offer',
            'is_active' => true,
            'sort_order' => 1,
            'expiry_date' => now()->addMonth(),
        ]);

        ShopReview::factory()->create([
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_PENDING,
        ]);

        $response = $this->getJson('/api/shops/kiztopia');
        $response->assertOk();
        $response->assertJsonPath('data.title', 'Kiztopia HK');
        $response->assertJsonPath('data.subtitle', 'Kiztopia');
        $response->assertJsonPath('data.slug', 'kiztopia');
        $response->assertJsonPath('data.rating_avg', 4.5);
        $response->assertJsonPath('data.reviews_count', 1);
        $response->assertJsonPath('data.card_badge', '【親子】');
        $response->assertJsonPath('data.promo_highlights.0', '9 折起優惠');
        $response->assertJsonPath('data.category_tags.0', 'Indoor play');
        $response->assertJsonPath('data.tabs.0.key', 'products');
        $response->assertJsonPath('data.tabs.3.label', '評論');
        $this->assertStringContainsString('shops/kiztopia-1.jpg', (string) $response->json('data.gallery.0.image_url'));
        $response->assertJsonPath('data.products_tab.products.0.name', 'Weekday pass');
        $response->assertJsonPath('data.products_tab.products.0.cta_url', 'https://example.com/buy');
        $response->assertJsonPath('data.offers_tab.promotions.0.title', 'Summer deal');
        $response->assertJsonPath('data.offers_tab.promotions.0.description', 'Limited summer offer');
        $response->assertJsonPath('data.sidebar.featured_offer.cta_url', 'https://example.com/buy');
        $response->assertJsonPath('data.info_tab.address', 'Shop 123, Mall');
        $response->assertJsonPath('data.sidebar.featured_offer.type', 'product');
        $response->assertJsonPath('data.sidebar.branches_total', 1);
        $response->assertJsonPath('data.sidebar.branches.0.is_primary', true);
        $response->assertJsonPath('data.ad_placements.sidebar_top', 'shop_detail_sidebar_top');
        $response->assertJsonPath('data.disclaimer', '資料只供參考，請與商戶確認詳情');

        $sectionKeys = collect($response->json('data.products_tab.sections'))->pluck('key')->all();
        $this->assertContains('intro', $sectionKeys);
        $this->assertContains('facilities', $sectionKeys);
        $this->assertContains('services', $sectionKeys);
    }

    public function test_shop_detail_excludes_inactive_products_and_expired_promotions(): void
    {
        $shop = Shop::factory()->create([
            'slug' => 'deal-shop',
            'is_active' => true,
        ]);

        ShopProduct::query()->create([
            'shop_id' => $shop->id,
            'name' => 'Hidden product',
            'is_active' => false,
            'sort_order' => 1,
        ]);

        ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Expired promo',
            'is_active' => true,
            'expiry_date' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/shops/deal-shop');
        $response->assertOk();
        $response->assertJsonPath('data.products_tab.products', []);
        $response->assertJsonPath('data.offers_tab.promotions', []);
        $response->assertJsonPath('data.sidebar.featured_offer', null);
    }

    public function test_shop_reviews_endpoint_returns_only_approved_reviews(): void
    {
        $shop = Shop::factory()->create([
            'slug' => 'review-shop',
            'is_active' => true,
        ]);
        $customer = Customer::factory()->create(['name' => 'Alice']);

        ShopReview::factory()->create([
            'shop_id' => $shop->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'title' => 'Great for kids',
            'comment' => 'Great place',
            'tags' => ['親子', '情侶'],
            'visit_date' => '2026-01-15',
            'helpful_count' => 12,
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'shop_id' => $shop->id,
            'rating' => 1,
            'comment' => 'Pending review',
            'status' => ShopReview::STATUS_PENDING,
        ]);

        $response = $this->getJson('/api/shops/review-shop/reviews');
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.rating', 5);
        $response->assertJsonPath('data.0.title', 'Great for kids');
        $response->assertJsonPath('data.0.comment', 'Great place');
        $response->assertJsonPath('data.0.tags.0', '親子');
        $response->assertJsonPath('data.0.visit_date', '2026-01-15');
        $response->assertJsonPath('data.0.helpful_count', 12);
        $response->assertJsonPath('data.0.author_name', 'Alice');
        $response->assertJsonPath('meta.total', 1);
    }

    public function test_shop_detail_includes_related_shops_coupons_and_posts(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $shop = Shop::factory()->create([
            'category_id' => $category->id,
            'slug' => 'main-shop',
            'label' => 'Main Shop',
            'is_active' => true,
            'listing_sort_order' => 10,
        ]);

        Shop::factory()->create([
            'category_id' => $category->id,
            'slug' => 'related-shop',
            'label' => 'Related Shop',
            'is_active' => true,
            'listing_sort_order' => 5,
        ]);

        $coupon = SimpleCoupon::query()->create([
            'title' => 'Shop coupon',
            'slug' => 'shop-coupon',
            'content_html' => '<p>Save more</p>',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
            'expires_at' => now()->addWeek(),
            'cta_type' => SimpleCoupon::CTA_CLAIM,
        ]);
        $coupon->categories()->attach($category->id);

        $post = BlogPost::factory()->create([
            'status' => BlogPost::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
            'title_tc' => 'Shop guide post',
        ]);
        $post->shops()->attach($shop->id);

        $response = $this->getJson('/api/shops/main-shop');
        $response->assertOk();
        $response->assertJsonPath('data.related_shops.0.title', 'Related Shop');
        $response->assertJsonPath('data.coupons_carousel.0.title', 'Shop coupon');
        $response->assertJsonPath('data.related_posts.0.title', 'Shop guide post');
    }

    public function test_shop_detail_includes_additional_branches(): void
    {
        $shop = Shop::factory()->create([
            'slug' => 'branch-shop',
            'label' => 'Main Shop',
            'address' => 'Primary address',
            'is_active' => true,
        ]);

        $shop->branches()->create([
            'label' => 'Tsim Sha Tsui',
            'address' => 'TST Mall',
            'google_map_url' => 'https://maps.example/tst',
            'phone' => '1111 2222',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        $shop->branches()->create([
            'label' => 'Sha Tin',
            'address' => 'ST Plaza',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/shops/branch-shop');
        $response->assertOk();
        $response->assertJsonPath('data.sidebar.branches_total', 3);
        $response->assertJsonPath('data.sidebar.branches.0.is_primary', true);
        $response->assertJsonPath('data.sidebar.branches.1.label', 'Tsim Sha Tsui');
        $response->assertJsonPath('data.sidebar.branches.2.label', 'Sha Tin');
    }

    public function test_shop_detail_uses_promotion_cta_when_no_products(): void
    {
        $shop = Shop::factory()->create([
            'slug' => 'promo-only-shop',
            'is_active' => true,
        ]);

        ShopPromotion::factory()->create([
            'shop_id' => $shop->id,
            'title' => 'Member deal',
            'cta_url' => 'https://example.com/member-deal',
            'is_active' => true,
            'sort_order' => 1,
            'expiry_date' => now()->addMonth(),
        ]);

        $response = $this->getJson('/api/shops/promo-only-shop');
        $response->assertOk();
        $response->assertJsonPath('data.sidebar.featured_offer.type', 'promotion');
        $response->assertJsonPath('data.sidebar.featured_offer.cta_url', 'https://example.com/member-deal');
        $response->assertJsonPath('data.offers_tab.promotions.0.cta_url', 'https://example.com/member-deal');
    }
}
