<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Shop;
use App\Models\SimpleCoupon;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_returns_only_published_posts(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['label' => '室內玩樂場', 'is_active' => true]);
        $tag = Tag::create(['name' => '夾公仔機']);

        $published = BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'title_en' => 'Published guide',
            'title_tc' => 'Published guide',
            'slug' => 'published-guide',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_featured' => true,
            'show_promotion' => true,
            'promo_highlights' => ['9 折起優惠'],
            'primary_category_id' => $category->id,
            'image_url' => 'https://example.com/card.jpg',
        ]);
        $published->categories()->attach($category->id);
        $published->tags()->attach($tag->id);

        BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'slug' => 'draft-guide',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->getJson('/api/blog/posts');

        $response->assertOk();
        $response->assertJsonPath('data.0.slug', 'published-guide');
        $response->assertJsonPath('data.0.badges.show_deals_label', true);
        $response->assertJsonPath('data.0.promo_highlights.0', '9 折起優惠');
        $response->assertJsonPath('data.0.primary_category.label', '室內玩樂場');
        $response->assertJsonCount(1, 'data');
    }

    public function test_blog_show_returns_detail_with_coupons_and_sidebar(): void
    {
        $admin = User::factory()->create();
        $shop = Shop::factory()->create([
            'label' => 'JP Wan Chai',
            'address' => '88 Hennessy Road',
            'is_active' => true,
        ]);
        $coupon = SimpleCoupon::query()->create([
            'title' => 'Student 85折',
            'slug' => 'student-85',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
            'cta_type' => SimpleCoupon::CTA_LINK,
            'content_html' => '<p>Coupon body</p>',
            'thumbnail_image' => 'https://example.com/coupon.jpg',
            'detail_url' => 'https://example.com/coupon',
        ]);

        $post = BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'title_en' => 'Joypolis offer',
            'title_tc' => 'Joypolis offer',
            'slug' => 'joypolis-offer',
            'status' => 'published',
            'published_at' => now()->subHour(),
            'show_promotion' => true,
            'featured_image_url' => 'https://example.com/hero.jpg',
            'primary_shop_id' => $shop->id,
            'primary_simple_coupon_id' => $coupon->id,
        ]);
        $post->simpleCoupons()->attach($coupon->id);
        $post->shops()->attach($shop->id);

        $response = $this->getJson('/api/blog/posts/joypolis-offer');

        $response->assertOk();
        $response->assertJsonPath('data.slug', 'joypolis-offer');
        $response->assertJsonPath('data.show_promotion_header', true);
        $response->assertJsonPath('data.sidebar.promo_card.title', 'Student 85折');
        $response->assertJsonPath('data.sidebar.stores.0.label', 'JP Wan Chai');
        $response->assertJsonPath('data.coupons.0.id', $coupon->id);
    }

    public function test_blog_show_without_promotion_hides_promo_header(): void
    {
        $admin = User::factory()->create();

        BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'slug' => 'tao-bin-guide',
            'status' => 'published',
            'published_at' => now(),
            'show_promotion' => false,
            'promo_highlights' => ['should not show'],
        ]);

        $response = $this->getJson('/api/blog/posts/tao-bin-guide');

        $response->assertOk();
        $response->assertJsonPath('data.show_promotion_header', false);
        $response->assertJsonPath('data.promo_highlights', []);
        $response->assertJsonPath('data.sidebar.promo_card', null);
    }

    public function test_blog_index_filters_by_marketplace_category(): void
    {
        $admin = User::factory()->create();
        $catA = Category::factory()->create(['label' => 'A', 'is_active' => true]);
        $catB = Category::factory()->create(['label' => 'B', 'is_active' => true]);

        $postA = BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'slug' => 'post-a',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $postA->categories()->attach($catA->id);

        $postB = BlogPost::factory()->create([
            'admin_id' => $admin->id,
            'slug' => 'post-b',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $postB->categories()->attach($catB->id);

        $response = $this->getJson('/api/blog/posts?category_id='.$catA->id);

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.slug', 'post-a');
    }
}
