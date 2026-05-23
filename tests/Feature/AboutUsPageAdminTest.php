<?php

namespace Tests\Feature;

use App\Models\AboutUsPage;
use App\Models\SitePageLayout;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutUsPageAdminTest extends TestCase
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

    public function test_guest_cannot_view_about_us_page_settings(): void
    {
        $response = $this->get(route('admin.page.about-us.edit'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_view_about_us_page_settings(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.page.about-us.edit'));

        $response->assertOk();
        $response->assertSee('About Us page');
        $response->assertSee('我們的理念');
    }

    public function test_super_admin_can_update_about_us_page_content(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->put(route('admin.page.about-us.update'), [
            'intro_text' => 'Platform mission copy.',
            'clear_top_banner_desktop' => false,
            'clear_top_banner_tablet' => false,
            'clear_top_banner_mobile' => false,
            'top_banner_link_new_tab' => false,
            'philosophy' => [
                'title' => '我們的理念',
                'subtitle' => 'Subtitle text',
                'items' => [
                    [
                        'image' => 'about/philosophy-1.webp',
                        'title' => '探索',
                        'description' => 'Desc',
                    ],
                ],
            ],
            'core_values' => [
                'title' => '我們的核心價值',
                'subtitle' => '',
                'items' => [
                    [
                        'letter' => 'X',
                        'keyword' => '探索',
                        'title' => 'Xplore',
                        'description' => 'Value desc',
                        'icon_image' => 'about/icon-x.webp',
                        'accent' => 'yellow',
                    ],
                ],
            ],
            'vision' => [
                'title' => '我們的願景',
                'subtitle' => '',
                'image' => 'about/vision.webp',
                'overlays' => ['分享好物', '積極探索', '創造美好'],
            ],
            'merchant_featured' => [
                'title' => '想提供商戶資訊？',
                'subtitle' => '',
                'slides' => [],
                'cta_label' => 'MORE',
                'cta_url' => '/merchants',
            ],
            'video' => [
                'enabled' => true,
                'poster_image' => null,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            'collaboration' => [
                'title' => '想與我們合作？',
                'subtitle' => '',
                'cards' => [],
                'cta_label' => '了解更多',
                'cta_url' => null,
            ],
            'partners' => ['title' => '合作夥伴', 'logos' => []],
            'clients' => ['title' => '我們的客戶', 'logos' => []],
            'faq_items' => [
                [
                    'question' => 'What is the platform?',
                    'answer_html' => '<p>A platform.</p>',
                    'is_active' => true,
                ],
            ],
            'contact_section' => [
                'heading_line_1' => '有其他問題？',
                'heading_line_2' => '歡迎聯絡我們！',
                'background_image' => null,
            ],
        ]);

        $response->assertRedirect(route('admin.page.about-us.edit'));
        $response->assertSessionHas('success');

        $page = AboutUsPage::instance();
        $this->assertSame('Platform mission copy.', $page->intro_text);
        $this->assertSame('探索', $page->philosophy['items'][0]['title']);
        $this->assertSame('What is the platform?', $page->faq_items[0]['question']);
        $this->assertStringContainsString('<p>A platform.</p>', $page->faq_items[0]['answer_html']);

        $layout = SitePageLayout::forPageKey('about_us');
        $this->assertSame('about_us', $layout->page_key);
    }
}
