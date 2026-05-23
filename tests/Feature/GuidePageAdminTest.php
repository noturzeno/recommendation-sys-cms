<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\ShopPromotion;
use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\AdPlacementSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuidePageAdminTest extends TestCase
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

    public function test_super_admin_can_view_guide_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.guide.edit'));

        $response->assertOk();
        $response->assertSee('Hero banner');
        $response->assertSee('xBirds 專屬攻略', false);
        $response->assertSee('精選優惠', false);
    }

    public function test_super_admin_can_update_guide_page_hero_alt(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->put(route('admin.page.guide.update'), [
            'top_banner_alt_text' => 'xBirds 專屬攻略',
            'top_banner_link_new_tab' => false,
            'clear_top_banner_desktop' => false,
            'clear_top_banner_tablet' => false,
            'clear_top_banner_mobile' => false,
            'featured_promos_section' => [
                'title' => '精選優惠',
                'see_more_label' => '查看更多',
                'see_more_url' => '/coupons',
            ],
        ]);

        $response->assertRedirect(route('admin.page.guide.edit'));
        $layout = SitePageLayout::forPageKey('guide');
        $this->assertSame('xBirds 專屬攻略', $layout->top_banner_alt_text);
        $this->assertSame('精選優惠', $layout->guide_settings['featured_promos_section']['title'] ?? null);
    }

    public function test_guide_ad_placements_are_seeded(): void
    {
        $this->seed(AdPlacementSeeder::class);

        foreach (['guide_inline_banner', 'guide_leaderboard', 'guide_footer_banner'] as $key) {
            $this->assertNotNull(\App\Models\AdPlacement::query()->where('key', $key)->first());
        }
    }
}
