<?php

namespace Tests\Feature;

use App\Models\FaqCategory;
use App\Models\FaqItem;
use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\FaqPageSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqPageAdminTest extends TestCase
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

    public function test_super_admin_can_view_faq_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.faq.edit'));

        $response->assertOk();
        $response->assertSee('Hero banner');
    }

    public function test_super_admin_can_update_faq_page_hero_title(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->put(route('admin.page.faq.update'), [
            'top_banner_alt_text' => '常見問題',
            'top_banner_link_new_tab' => false,
        ]);

        $response->assertRedirect(route('admin.page.faq.edit'));
        $layout = SitePageLayout::forPageKey('faq');
        $this->assertSame('常見問題', $layout->top_banner_alt_text);
    }

    public function test_super_admin_can_manage_faq_items(): void
    {
        $this->actingAsSuperAdmin();
        $this->seed(FaqPageSeeder::class);

        $category = FaqCategory::query()->where('slug', 'about-platform')->firstOrFail();

        $response = $this->post(route('admin.faq.items.store'), [
            'faq_category_id' => $category->id,
            'question' => 'Test question?',
            'answer_html' => '<p>Test answer</p>',
            'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
            'images' => [],
            'sort_order' => 99,
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('faq_items', [
            'faq_category_id' => $category->id,
            'question' => 'Test question?',
            'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
        ]);
    }

    public function test_super_admin_can_update_faq_category(): void
    {
        $this->actingAsSuperAdmin();
        $this->seed(FaqPageSeeder::class);

        $category = FaqCategory::query()->where('slug', 'account')->firstOrFail();

        $response = $this->put(route('admin.faq.categories.update', $category), [
            'label' => '帳戶管理',
            'slug' => 'account',
            'icon_key' => FaqCategory::ICON_ACCOUNT,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.faq.categories.index'));
        $this->assertDatabaseHas('faq_categories', [
            'id' => $category->id,
            'label' => '帳戶管理',
        ]);
    }
}
