<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Shop;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPostAdminTest extends TestCase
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

    public function test_super_admin_can_create_blog_post_with_frontend_fields(): void
    {
        $this->actingAsSuperAdmin();
        $category = Category::factory()->create(['is_active' => true]);
        $tag = Tag::create(['name' => '彈珠機']);
        $shop = Shop::factory()->create(['is_active' => true]);

        $response = $this->post(route('admin.content.blog-posts.store'), [
            'title' => 'Tao Bin drinks',
            'slug' => 'tao-bin-drinks',
            'excerpt' => 'Hot picks',
            'content' => '<p>Body</p>',
            'status' => 'draft',
            'blog_category_id' => '',
            'category_ids' => [$category->id],
            'tag_ids' => [$tag->id],
            'shop_ids' => [$shop->id],
            'primary_category_id' => $category->id,
            'primary_shop_id' => $shop->id,
            'promo_highlights' => ['9 折起優惠', '免費送優惠券'],
            'is_sponsored' => '1',
            'show_promotion' => '1',
            'is_featured' => '1',
            'sort_order' => 10,
        ]);

        $response->assertRedirect();
        $post = BlogPost::query()->where('slug', 'tao-bin-drinks')->firstOrFail();
        $this->assertTrue($post->is_sponsored);
        $this->assertTrue($post->show_promotion);
        $this->assertSame(['9 折起優惠', '免費送優惠券'], $post->promo_highlights);
        $this->assertDatabaseHas('blog_post_category', [
            'blog_post_id' => $post->id,
            'category_id' => $category->id,
        ]);
        $this->assertDatabaseHas('blog_post_tag', [
            'blog_post_id' => $post->id,
            'tag_id' => $tag->id,
        ]);
        $this->assertDatabaseHas('blog_post_shop', [
            'blog_post_id' => $post->id,
            'shop_id' => $shop->id,
        ]);
    }
}
