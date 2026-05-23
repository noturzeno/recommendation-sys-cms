<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_groups', function (Blueprint $table) {
            $table->string('label_tc', 255)->nullable()->after('label');
        });

        Schema::table('category_filter_options', function (Blueprint $table) {
            $table->string('label_tc', 255)->nullable()->after('label');
        });

        $defaults = [
            'search_placeholder' => '探索機種 / 優惠/ 資訊',
            'tabs' => [
                ['key' => 'shops', 'label_tc' => '機/商戶'],
                ['key' => 'offers', 'label_tc' => '優惠'],
                ['key' => 'info', 'label_tc' => '資訊'],
            ],
            'filter_category_id' => null,
            'sort_options' => [
                ['value' => 'popular', 'label' => '最受歡迎'],
                ['value' => 'ranking', 'label' => '綜合排名'],
            ],
            'offers_sections' => [
                'featured_promos' => [
                    'title' => '精選優惠',
                    'subtitle' => null,
                ],
                'coupons' => [
                    'title' => '優惠卷',
                    'subtitle' => '精選超值優惠券，即領即用，讓你輕鬆享受最抵消費體驗。',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                ],
                'latest_promos' => [
                    'title' => '雀數推介',
                    'subtitle' => '集合更多精明著數推介，讓你日日都有驚喜優惠。',
                    'see_more_label' => '查看更多',
                    'see_more_url' => '/coupons',
                    'items' => [],
                ],
            ],
        ];

        $rows = DB::table('site_page_layouts')->where('page_key', 'search_result')->get();
        foreach ($rows as $row) {
            $settings = json_decode($row->search_result_settings ?? '{}', true);
            if (! is_array($settings)) {
                $settings = [];
            }
            $merged = array_replace_recursive($defaults, $settings);
            $existingSort = is_array($settings['sort_options'] ?? null) ? $settings['sort_options'] : [];
            if ($existingSort === []) {
                $merged['sort_options'] = $defaults['sort_options'];
            } else {
                $hasPopular = collect($existingSort)->contains(fn ($option) => ($option['value'] ?? '') === 'popular');
                if (! $hasPopular) {
                    $merged['sort_options'] = array_merge($defaults['sort_options'], $existingSort);
                } else {
                    $popular = collect($existingSort)->firstWhere('value', 'popular');
                    $others = collect($existingSort)
                        ->reject(fn ($option) => ($option['value'] ?? '') === 'popular')
                        ->values()
                        ->all();
                    $merged['sort_options'] = array_merge([$popular], $others);
                }
            }
            foreach (['info_section', 'guide_section'] as $sectionKey) {
                if (! isset($merged[$sectionKey]) || ! is_array($merged[$sectionKey])) {
                    $merged[$sectionKey] = [];
                }
                $merged[$sectionKey] = array_merge([
                    'blog_category_id' => null,
                    'pinned_post_ids' => [],
                    'limit' => 12,
                ], $merged[$sectionKey]);
            }
            DB::table('site_page_layouts')
                ->where('id', $row->id)
                ->update(['search_result_settings' => json_encode($merged)]);
        }
    }

    public function down(): void
    {
        Schema::table('category_filter_options', function (Blueprint $table) {
            $table->dropColumn('label_tc');
        });

        Schema::table('category_groups', function (Blueprint $table) {
            $table->dropColumn('label_tc');
        });
    }
};
