<?php

namespace Tests\Feature;

use App\Models\FaqCategory;
use App\Models\FaqItem;
use App\Models\SitePageLayout;
use Database\Seeders\FaqPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqPageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_api_returns_categories_with_active_items(): void
    {
        $this->seed(FaqPageSeeder::class);
        SitePageLayout::forPageKey('faq')->update(['top_banner_alt_text' => '常見問題']);

        $response = $this->getJson('/api/faq');

        $response->assertOk();
        $response->assertJsonPath('hero.title', '常見問題');
        $response->assertJsonStructure([
            'hero' => ['title', 'banner' => ['desktop', 'tablet', 'mobile', 'alt', 'link_url', 'link_new_tab']],
            'categories' => [
                '*' => [
                    'id',
                    'slug',
                    'label',
                    'icon_key',
                    'sort_order',
                    'items' => [
                        '*' => ['id', 'question', 'answer_html', 'layout_mode', 'images', 'cta', 'sort_order'],
                    ],
                ],
            ],
        ]);

        $categories = $response->json('categories');
        $this->assertCount(7, $categories);
        $this->assertSame('about-xbirds', $categories[0]['slug']);
        $this->assertSame('關於xBirds', $categories[0]['label']);

        $firstItem = $categories[0]['items'][0] ?? null;
        $this->assertNotNull($firstItem);
        $this->assertSame('xBirds 是什麼？', $firstItem['question']);
        $this->assertSame('expanded_single', $firstItem['layout_mode']);
        $this->assertSame('立即註冊', $firstItem['cta']['label'] ?? null);
    }

    public function test_faq_api_excludes_inactive_categories_and_items(): void
    {
        $this->seed(FaqPageSeeder::class);

        $category = FaqCategory::query()->where('slug', 'partner')->firstOrFail();
        $category->update(['is_active' => false]);

        FaqItem::query()->where('faq_category_id', $category->id)->update(['is_active' => false]);

        $response = $this->getJson('/api/faq');

        $response->assertOk();
        $slugs = collect($response->json('categories'))->pluck('slug')->all();
        $this->assertNotContains('partner', $slugs);
    }
}
