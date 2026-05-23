<?php

namespace Tests\Feature;

use App\Models\PromotionLandingPage;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionLandingPageAdminTest extends TestCase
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
    protected function validPagePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Spring Sale',
            'slug' => 'spring-sale',
            'status' => PromotionLandingPage::STATUS_DRAFT,
            'published_at' => null,
            'meta_title' => null,
            'meta_description' => null,
            'blocks' => [
                [
                    'type' => 'hero',
                    'title' => 'Hero title',
                    'subtitle' => '',
                    'cta_label' => 'Join',
                    'cta_url' => 'https://example.com',
                    'alt_text' => '',
                    'image_desktop' => '',
                    'image_tablet' => '',
                    'image_mobile' => '',
                ],
            ],
        ], $overrides);
    }

    public function test_guest_cannot_access_index(): void
    {
        $response = $this->get(route('admin.promotion_landings.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_cannot_store(): void
    {
        $response = $this->post(route('admin.promotion_landings.store'), $this->validPagePayload());
        $response->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_create_promotion_landing_with_blocks(): void
    {
        $this->actingAsSuperAdmin();

        $payload = $this->validPagePayload([
            'blocks' => [
                [
                    'type' => 'hero',
                    'title' => 'Main headline',
                    'subtitle' => 'Sub',
                    'cta_label' => 'Go',
                    'cta_url' => 'https://example.com/x',
                    'alt_text' => 'Alt',
                    'image_desktop' => '',
                    'image_tablet' => '',
                    'image_mobile' => '',
                ],
            ],
        ]);

        $response = $this->post(route('admin.promotion_landings.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('promotion_landing_pages', [
            'slug' => 'spring-sale',
            'title' => 'Spring Sale',
        ]);
        $page = PromotionLandingPage::query()->where('slug', 'spring-sale')->first();
        $this->assertNotNull($page);
        $blocks = $page->blocks;
        $this->assertIsArray($blocks);
        $this->assertCount(1, $blocks);
        $this->assertSame('hero', $blocks[0]['type']);
        $this->assertSame('Main headline', $blocks[0]['title']);
    }

    public function test_store_rejects_duplicate_slug(): void
    {
        $this->actingAsSuperAdmin();
        PromotionLandingPage::factory()->create(['slug' => 'existing-slug']);

        $payload = $this->validPagePayload(['slug' => 'existing-slug']);
        $response = $this->post(route('admin.promotion_landings.store'), $payload);

        $response->assertSessionHasErrors('slug');
        $this->assertSame(1, PromotionLandingPage::query()->where('slug', 'existing-slug')->count());
    }

    public function test_store_rejects_invalid_block_type(): void
    {
        $this->actingAsSuperAdmin();
        $payload = $this->validPagePayload();
        $payload['blocks'][0]['type'] = 'not_a_real_type';

        $response = $this->post(route('admin.promotion_landings.store'), $payload);

        $response->assertSessionHasErrors();
    }

    public function test_super_admin_can_update_promotion_landing_blocks(): void
    {
        $this->actingAsSuperAdmin();
        $page = PromotionLandingPage::factory()->create([
            'slug' => 'edit-me',
            'blocks' => [
                ['type' => 'hero', 'title' => 'Old', 'subtitle' => null, 'cta_label' => null, 'cta_url' => null, 'image_desktop' => null, 'image_tablet' => null, 'image_mobile' => null, 'alt_text' => null],
            ],
        ]);

        $payload = $this->validPagePayload([
            'slug' => 'edit-me',
            'title' => 'Updated title',
            'blocks' => [
                [
                    'type' => 'hero',
                    'title' => 'New headline',
                    'subtitle' => '',
                    'cta_label' => '',
                    'cta_url' => '',
                    'alt_text' => '',
                    'image_desktop' => '',
                    'image_tablet' => '',
                    'image_mobile' => '',
                ],
            ],
        ]);

        $response = $this->put(route('admin.promotion_landings.update', $page), $payload);

        $response->assertRedirect(route('admin.promotion_landings.edit', $page));
        $response->assertSessionHas('success');
        $page->refresh();
        $this->assertSame('Updated title', $page->title);
        $this->assertSame('New headline', $page->blocks[0]['title']);
    }

    public function test_super_admin_can_save_homepage_card_image_fields(): void
    {
        $this->actingAsSuperAdmin();
        $page = PromotionLandingPage::factory()->create(['slug' => 'card-image-page']);

        $payload = $this->validPagePayload([
            'slug' => 'card-image-page',
            'card_image_url' => 'https://cdn.example/home-card.jpg',
            'card_alt_text' => 'Summer promo card',
        ]);

        $response = $this->put(route('admin.promotion_landings.update', $page), $payload);

        $response->assertRedirect(route('admin.promotion_landings.edit', $page));
        $page->refresh();
        $this->assertSame('https://cdn.example/home-card.jpg', $page->card_image_url);
        $this->assertSame('Summer promo card', $page->card_alt_text);
    }

    public function test_super_admin_can_save_colored_richtext_and_table_title(): void
    {
        $this->actingAsSuperAdmin();

        $payload = $this->validPagePayload([
            'blocks' => [
                [
                    'type' => 'richtext_cta',
                    'body_html' => '<p><span style="color:#e60012;background-color:#fff000;">Important</span><script>alert(1)</script></p>',
                    'cta_label' => '',
                    'cta_url' => '',
                ],
                [
                    'type' => 'comparison_table',
                    'section_title' => 'Price details',
                    'column_headers' => ['Price', 'Includes'],
                    'rows' => [
                        [
                            'feature_label' => 'Single ticket',
                            'cells' => [
                                ['kind' => 'text', 'text' => '$88'],
                                ['kind' => 'text', 'text' => 'Admission'],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $response = $this->post(route('admin.promotion_landings.store'), $payload);

        $response->assertRedirect();
        $page = PromotionLandingPage::query()->where('slug', 'spring-sale')->firstOrFail();
        $this->assertStringContainsString('color:#e60012', $page->blocks[0]['body_html']);
        $this->assertStringNotContainsString('<script>', $page->blocks[0]['body_html']);
        $this->assertSame('Price details', $page->blocks[1]['section_title']);
    }

    public function test_update_rejects_slug_collision_with_other_page(): void
    {
        $this->actingAsSuperAdmin();
        PromotionLandingPage::factory()->create(['slug' => 'taken']);
        $page = PromotionLandingPage::factory()->create(['slug' => 'mine']);

        $payload = $this->validPagePayload([
            'slug' => 'taken',
            'title' => $page->title,
        ]);

        $response = $this->put(route('admin.promotion_landings.update', $page), $payload);

        $response->assertSessionHasErrors('slug');
    }

    public function test_super_admin_can_save_extended_figma_aligned_blocks(): void
    {
        $this->actingAsSuperAdmin();

        $payload = $this->validPagePayload([
            'blocks' => [
                [
                    'type' => 'page_intro',
                    'visible' => '1',
                    'show_cta' => '1',
                    'show_share' => '1',
                    'headline' => '【元氣彈珠優惠第2彈】',
                    'intro_html' => '<p>Intro copy</p>',
                    'cta_label' => '按此前往購買',
                    'cta_url' => 'https://example.com/buy',
                ],
                [
                    'type' => 'voucher_strip',
                    'visible' => '1',
                    'section_title' => '新會員優惠卷',
                    'layout' => 'expand',
                    'collapsed_rows' => '1',
                    'expand_more_label' => '查看更多',
                    'expand_less_label' => '隱藏部分',
                    'items' => [
                        [
                            'image' => 'https://example.com/v.png',
                            'title' => 'Voucher title',
                            'subtitle' => 'Subtitle',
                            'detail_url' => 'https://example.com/detail',
                            'button_label' => '領取',
                            'tab_label' => '',
                        ],
                    ],
                ],
                [
                    'type' => 'content_slider',
                    'visible' => '1',
                    'section_title' => '元氣彈珠優惠第1彈',
                    'items' => [
                        [
                            'image' => 'https://example.com/s.png',
                            'title' => '優惠1',
                            'body' => 'Description text',
                            'link_url' => '',
                        ],
                    ],
                ],
                [
                    'type' => 'video',
                    'visible' => '1',
                    'section_title' => '元氣彈珠最新活動影片',
                    'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'poster_image' => '',
                ],
                [
                    'type' => 'store_locations',
                    'visible' => '1',
                    'section_title' => '分店網絡',
                ],
            ],
        ]);

        $response = $this->post(route('admin.promotion_landings.store'), $payload);
        $response->assertRedirect();

        $page = PromotionLandingPage::query()->where('slug', 'spring-sale')->firstOrFail();
        $this->assertSame('page_intro', $page->blocks[0]['type']);
        $this->assertTrue($page->blocks[0]['show_share']);
        $this->assertSame('voucher_strip', $page->blocks[1]['type']);
        $this->assertSame('expand', $page->blocks[1]['layout']);
        $this->assertSame('content_slider', $page->blocks[2]['type']);
        $this->assertSame('video', $page->blocks[3]['type']);
        $this->assertSame('store_locations', $page->blocks[4]['type']);
    }

    public function test_super_admin_can_delete_promotion_landing(): void
    {
        $this->actingAsSuperAdmin();
        $page = PromotionLandingPage::factory()->create(['slug' => 'delete-me']);

        $response = $this->delete(route('admin.promotion_landings.destroy', $page));

        $response->assertRedirect(route('admin.promotion_landings.index'));
        $response->assertSessionHas('success');
        $this->assertNull(PromotionLandingPage::query()->find($page->id));
    }
}
