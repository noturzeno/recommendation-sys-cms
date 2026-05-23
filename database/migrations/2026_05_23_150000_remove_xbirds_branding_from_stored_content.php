<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $textReplacements = [
        'xBirds 情報區' => '情報區',
        'xBirds 專屬攻略' => '專屬攻略',
        'xBirds 特色' => '平台特色',
        '讓你成為 xBirds 達人！' => '成為達人！',
        'xBirds免費' => '本平台免費',
        'xBirds ' => '本平台 ',
        'xBirds' => '本平台',
        'XBirds' => '平台',
        '關於xBirds' => '關於平台',
        '與xBirds合作' => '與平台合作',
        'about-xbirds' => 'about-platform',
        'xbirds-intro' => 'platform-intro',
        'xbirds-info' => 'platform-info',
        'xBirds Intro' => 'Platform Intro',
        'xBirds Info' => 'Platform Info',
        '我們的核心價值 (XBIRDS)' => '我們的核心價值',
    ];

    public function up(): void
    {
        if (Schema::hasTable('blog_posts') && Schema::hasColumn('blog_posts', 'guide_badge_type')) {
            DB::table('blog_posts')
                ->where('guide_badge_type', 'xbirds_pick')
                ->update(['guide_badge_type' => 'editor_pick']);
        }

        if (Schema::hasTable('faq_categories')) {
            DB::table('faq_categories')
                ->where('slug', 'about-xbirds')
                ->update([
                    'slug' => 'about-platform',
                    'label' => '關於平台',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('blog_categories')) {
            DB::table('blog_categories')
                ->where('slug', 'xbirds-intro')
                ->update([
                    'slug' => 'platform-intro',
                    'name_en' => 'Platform Intro',
                    'updated_at' => now(),
                ]);

            DB::table('blog_categories')
                ->where('slug', 'xbirds-info')
                ->update([
                    'slug' => 'platform-info',
                    'name_en' => 'Platform Info',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('site_page_layouts')) {
            $columns = [
                'top_banner_alt_text',
                'home_settings',
                'search_result_settings',
                'guide_settings',
                'collaboration_settings',
            ];

            foreach (DB::table('site_page_layouts')->get() as $row) {
                $updates = [];

                foreach ($columns as $column) {
                    if (! property_exists($row, $column) || $row->{$column} === null) {
                        continue;
                    }

                    $value = is_string($row->{$column}) && $this->looksLikeJson($row->{$column})
                        ? $row->{$column}
                        : (is_array($row->{$column}) ? json_encode($row->{$column}) : (string) $row->{$column});

                    $replaced = $this->applyReplacements($value);

                    if ($replaced !== $value) {
                        $updates[$column] = $replaced;
                    }
                }

                if ($updates !== []) {
                    $updates['updated_at'] = now();
                    DB::table('site_page_layouts')->where('id', $row->id)->update($updates);
                }
            }
        }

        if (Schema::hasTable('faq_items')) {
            foreach (DB::table('faq_items')->get(['id', 'question', 'answer_html']) as $item) {
                $updates = [];

                foreach (['question', 'answer_html'] as $column) {
                    if ($item->{$column} === null) {
                        continue;
                    }

                    $replaced = $this->applyReplacements((string) $item->{$column});

                    if ($replaced !== $item->{$column}) {
                        $updates[$column] = $replaced;
                    }
                }

                if ($updates !== []) {
                    $updates['updated_at'] = now();
                    DB::table('faq_items')->where('id', $item->id)->update($updates);
                }
            }
        }

        if (Schema::hasTable('about_us_pages')) {
            foreach (DB::table('about_us_pages')->get() as $page) {
                $updates = [];

                foreach (['intro_text', 'philosophy', 'core_values', 'vision', 'merchant_featured', 'collaboration', 'faq_items'] as $column) {
                    if (! property_exists($page, $column) || $page->{$column} === null) {
                        continue;
                    }

                    $value = is_string($page->{$column}) ? $page->{$column} : json_encode($page->{$column});
                    $replaced = $this->applyReplacements($value);

                    if ($replaced !== $value) {
                        $updates[$column] = $replaced;
                    }
                }

                if ($updates !== []) {
                    $updates['updated_at'] = now();
                    DB::table('about_us_pages')->where('id', $page->id)->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        // Branding cleanup is not reversed automatically.
    }

    private function looksLikeJson(string $value): bool
    {
        $trimmed = ltrim($value);

        return $trimmed !== '' && ($trimmed[0] === '{' || $trimmed[0] === '[');
    }

    private function applyReplacements(string $value): string
    {
        return str_replace(
            array_keys($this->textReplacements),
            array_values($this->textReplacements),
            $value
        );
    }
};
