<?php

namespace Tests\Feature;

use App\Models\CouponListingFaqSection;
use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponListingPageAdminTest extends TestCase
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

    public function test_super_admin_can_view_coupon_listing_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.coupons.edit'));

        $response->assertOk();
        $response->assertSee('Listing hero banner');
    }

    public function test_super_admin_can_update_coupon_listing_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->put(route('admin.page.coupons.update'), [
            'faq_see_more_label' => '查看更多',
            'faq_see_more_url' => '/faq',
            'top_banner_link_new_tab' => false,
        ]);

        $response->assertRedirect(route('admin.page.coupons.edit'));
        $layout = SitePageLayout::forPageKey('coupons');
        $this->assertSame('查看更多', $layout->faq_see_more_label);
        $this->assertSame('/faq', $layout->faq_see_more_url);
    }

    public function test_faq_section_accepts_collapsed_layout_mode(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->post(route('admin.coupon_listing_faq_sections.store'), [
            'question' => 'How do coupons work?',
            'answer_html' => '<p>Answer text</p>',
            'layout_mode' => CouponListingFaqSection::LAYOUT_COLLAPSED,
            'images' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('coupon_listing_faq_sections', [
            'question' => 'How do coupons work?',
            'layout_mode' => CouponListingFaqSection::LAYOUT_COLLAPSED,
        ]);
    }
}
