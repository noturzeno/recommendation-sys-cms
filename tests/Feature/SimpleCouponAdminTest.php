<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\BlogPost;
use App\Models\SimpleCoupon;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SimpleCouponAdminTest extends TestCase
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

    /**
     * @return array<string, mixed>
     */
    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Spring event coupon',
            'short_description' => 'Limited-time family promo for spring events.',
            'slug' => 'spring-event-coupon',
            'thumbnail_image' => 'https://example.com/thumb.jpg',
            'category_ids' => [],
            'content_html' => '<p>Coupon details</p>',
            'expires_at' => null,
            'status' => SimpleCoupon::STATUS_DRAFT,
            'cta_type' => SimpleCoupon::CTA_CLAIM,
            'sort_order' => 0,
            'hit_score' => 0,
            'is_featured' => false,
        ], $overrides);
    }

    public function test_guest_cannot_access_index(): void
    {
        $response = $this->get(route('admin.simple_coupons.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_create_simple_coupon(): void
    {
        $this->actingAsSuperAdmin();
        $category = Category::factory()->create();

        $response = $this->post(route('admin.simple_coupons.store'), $this->validPayload([
            'category_ids' => [$category->id],
        ]));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('simple_coupons', [
            'slug' => 'spring-event-coupon',
            'title' => 'Spring event coupon',
            'short_description' => 'Limited-time family promo for spring events.',
            'thumbnail_image' => 'https://example.com/thumb.jpg',
            'status' => SimpleCoupon::STATUS_DRAFT,
            'cta_type' => SimpleCoupon::CTA_CLAIM,
        ]);
        $coupon = SimpleCoupon::query()->where('slug', 'spring-event-coupon')->firstOrFail();
        $this->assertDatabaseHas('category_simple_coupon', [
            'simple_coupon_id' => $coupon->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_store_requires_content_html(): void
    {
        $this->actingAsSuperAdmin();
        $payload = $this->validPayload(['content_html' => '']);

        $response = $this->post(route('admin.simple_coupons.store'), $payload);

        $response->assertSessionHasErrors('content_html');
    }

    public function test_store_rejects_duplicate_slug(): void
    {
        $this->actingAsSuperAdmin();
        SimpleCoupon::query()->create($this->validPayload());

        $response = $this->post(route('admin.simple_coupons.store'), $this->validPayload());

        $response->assertSessionHasErrors('slug');
    }

    public function test_super_admin_can_create_coupon_with_listing_fields(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->post(route('admin.simple_coupons.store'), $this->validPayload([
            'brand_name' => '元氣彈珠',
            'sort_order' => 5,
            'hit_score' => 120,
            'is_featured' => true,
            'cta_type' => SimpleCoupon::CTA_DISABLED,
            'cta_label' => '已領取',
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('simple_coupons', [
            'slug' => 'spring-event-coupon',
            'brand_name' => '元氣彈珠',
            'sort_order' => 5,
            'hit_score' => 120,
            'is_featured' => true,
            'cta_type' => SimpleCoupon::CTA_DISABLED,
            'cta_label' => '已領取',
        ]);
    }

    public function test_super_admin_can_update_simple_coupon(): void
    {
        $this->actingAsSuperAdmin();
        $coupon = SimpleCoupon::query()->create($this->validPayload());
        $category = Category::factory()->create();

        $response = $this->put(route('admin.simple_coupons.update', $coupon), $this->validPayload([
            'title' => 'Updated title',
            'short_description' => 'Updated short detail',
            'slug' => 'updated-spring-event-coupon',
            'thumbnail_image' => 'https://example.com/new-thumb.jpg',
            'category_ids' => [$category->id],
            'content_html' => '<p>Updated content</p>',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
        ]));

        $response->assertRedirect(route('admin.simple_coupons.edit', $coupon));
        $response->assertSessionHas('success');

        $coupon->refresh();
        $this->assertSame('Updated title', $coupon->title);
        $this->assertSame('Updated short detail', $coupon->short_description);
        $this->assertSame('updated-spring-event-coupon', $coupon->slug);
        $this->assertSame('https://example.com/new-thumb.jpg', $coupon->thumbnail_image);
        $this->assertSame(SimpleCoupon::STATUS_PUBLISHED, $coupon->status);
        $this->assertDatabaseHas('category_simple_coupon', [
            'simple_coupon_id' => $coupon->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_super_admin_can_delete_simple_coupon(): void
    {
        $this->actingAsSuperAdmin();
        $coupon = SimpleCoupon::query()->create($this->validPayload());

        $response = $this->delete(route('admin.simple_coupons.destroy', $coupon));

        $response->assertRedirect(route('admin.simple_coupons.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('simple_coupons', ['id' => $coupon->id]);
    }

    public function test_updating_coupon_to_draft_removes_it_from_blog_posts(): void
    {
        $admin = $this->actingAsSuperAdmin();
        $coupon = SimpleCoupon::query()->create($this->validPayload([
            'status' => SimpleCoupon::STATUS_PUBLISHED,
        ]));
        $post = BlogPost::query()->create([
            'admin_id' => $admin->id,
            'title_en' => 'Sample blog',
            'title_tc' => 'Sample blog',
            'slug' => 'sample-blog-post',
            'excerpt_en' => null,
            'excerpt_tc' => null,
            'content_en' => '<p>Body</p>',
            'content_tc' => '<p>Body</p>',
            'image_url' => null,
            'featured_image_url' => null,
            'meta_title_en' => null,
            'meta_title_tc' => null,
            'meta_description_en' => null,
            'meta_description_tc' => null,
            'meta_image' => null,
            'published_at' => null,
            'status' => 'draft',
            'views_count' => 0,
            'likes_count' => 0,
            'is_featured' => false,
            'blog_category_id' => null,
        ]);
        $post->simpleCoupons()->sync([$coupon->id]);
        $this->assertDatabaseHas('blog_post_simple_coupon', [
            'blog_post_id' => $post->id,
            'simple_coupon_id' => $coupon->id,
        ]);

        $response = $this->put(route('admin.simple_coupons.update', $coupon), $this->validPayload([
            'status' => SimpleCoupon::STATUS_DRAFT,
        ]));

        $response->assertRedirect(route('admin.simple_coupons.edit', $coupon));
        $this->assertDatabaseMissing('blog_post_simple_coupon', [
            'blog_post_id' => $post->id,
            'simple_coupon_id' => $coupon->id,
        ]);
    }

    public function test_super_admin_can_download_export_csv(): void
    {
        $this->actingAsSuperAdmin();
        SimpleCoupon::query()->create($this->validPayload());

        $response = $this->get(route('admin.simple_coupons.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $response->streamedContent();
        $this->assertStringContainsString('title,short_description,brand_name,cta_type,cta_label,slug,detail_url', $content);
        $this->assertStringContainsString('spring-event-coupon', $content);
        $this->assertStringContainsString(',claim,', $content);
    }

    public function test_super_admin_can_download_import_sample_csv(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.simple_coupons.import.sample'));

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString('title,short_description,brand_name,cta_type,cta_label,slug,detail_url', $content);
        $this->assertStringContainsString('元氣彈珠', $content);
    }

    public function test_super_admin_can_import_simple_coupons_from_csv(): void
    {
        $this->actingAsSuperAdmin();
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        $csvContent = implode("\n", [
            'title,short_description,slug,thumbnail_image,content_html,expires_at,status,category_ids',
            'Imported coupon,Short detail text,imported-coupon,http://127.0.0.1:8000/storage/photos/shares/x.jpg,"<p>Hello</p>",2026-12-31 08:00:00,published,"'.$categoryA->id.'|'.$categoryB->id.'"',
        ]);
        $file = UploadedFile::fake()->createWithContent('simple-coupons.csv', $csvContent);

        $response = $this->post(route('admin.simple_coupons.import'), [
            'import_file' => $file,
        ]);

        $response->assertRedirect(route('admin.simple_coupons.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('simple_coupons', [
            'slug' => 'imported-coupon',
            'title' => 'Imported coupon',
            'short_description' => 'Short detail text',
            'thumbnail_image' => '/storage/photos/shares/x.jpg',
            'status' => SimpleCoupon::STATUS_PUBLISHED,
        ]);
        $coupon = SimpleCoupon::query()->where('slug', 'imported-coupon')->firstOrFail();
        $this->assertDatabaseHas('category_simple_coupon', [
            'simple_coupon_id' => $coupon->id,
            'category_id' => $categoryA->id,
        ]);
        $this->assertDatabaseHas('category_simple_coupon', [
            'simple_coupon_id' => $coupon->id,
            'category_id' => $categoryB->id,
        ]);
    }
}
