<?php

namespace Tests\Feature;

use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchResultPageAdminTest extends TestCase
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

    public function test_super_admin_can_view_search_result_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.search-result.edit'));

        $response->assertOk();
        $response->assertSee('Empty state');
        $response->assertSee('Sort options');
    }

    public function test_super_admin_can_update_search_result_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->put(route('admin.page.search-result.update'), [
            'search_placeholder' => '探索機種 / 優惠/ 資訊',
            'filter_category_id' => null,
            'empty_title' => '找不到結果',
            'empty_subtitle' => '請重設篩選。',
            'sort_options' => [
                ['value' => 'popular', 'label' => '最受歡迎'],
                ['value' => 'ranking', 'label' => '綜合排名'],
            ],
            'offers_sections' => [
                'featured_promos' => ['title' => '精選優惠', 'subtitle' => 'Promo subtitle'],
                'coupons' => [
                    'title' => '優惠卷',
                    'subtitle' => 'Coupon subtitle',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                ],
                'latest_promos' => [
                    'title' => '雀數推介',
                    'subtitle' => 'Latest subtitle',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                    'items' => [],
                ],
            ],
            'info_section' => [
                'title' => 'xBirds 情報區',
                'subtitle' => 'Info subtitle',
                'see_more_label' => '查看更多',
                'see_more_url' => '/blog',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 9,
            ],
            'guide_section' => [
                'title' => 'xBirds 專屬攻略',
                'subtitle' => 'Guide subtitle',
                'see_more_label' => '查看更多',
                'see_more_url' => '/guides',
                'blog_category_id' => null,
                'pinned_post_ids' => [],
                'limit' => 9,
            ],
        ]);

        $response->assertRedirect(route('admin.page.search-result.edit'));

        $layout = SitePageLayout::forPageKey('search_result');
        $settings = $layout->search_result_settings;
        $this->assertSame('找不到結果', $settings['empty_title'] ?? null);
        $this->assertSame('探索機種 / 優惠/ 資訊', $settings['search_placeholder'] ?? null);
        $this->assertCount(2, $settings['sort_options'] ?? []);
        $this->assertSame('最受歡迎', $settings['sort_options'][0]['label'] ?? null);
        $this->assertSame('xBirds 情報區', $settings['info_section']['title'] ?? null);
        $this->assertSame(9, $settings['guide_section']['limit'] ?? null);
        $this->assertSame('雀數推介', $settings['offers_sections']['latest_promos']['title'] ?? null);
    }
}
