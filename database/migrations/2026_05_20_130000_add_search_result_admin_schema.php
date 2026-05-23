<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->json('search_result_settings')->nullable()->after('faq_see_more_url');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('listing_hero_image_path')->nullable()->after('thumbnail_url');
            $table->string('listing_hero_tablet_image_path')->nullable()->after('listing_hero_image_path');
            $table->string('listing_hero_mobile_image_path')->nullable()->after('listing_hero_tablet_image_path');
            $table->string('listing_hero_alt_text', 512)->nullable()->after('listing_hero_mobile_image_path');
        });

        Schema::table('category_filter_options', function (Blueprint $table) {
            $table->boolean('is_carousel_featured')->default(false)->after('is_active');
            $table->unsignedSmallInteger('carousel_sort_order')->nullable()->after('is_carousel_featured');
        });

        Schema::create('category_top_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->unsignedTinyInteger('sort_order');
            $table->timestamps();

            $table->unique(['category_id', 'shop_id']);
            $table->index(['category_id', 'sort_order']);
        });

        if (! DB::table('site_page_layouts')->where('page_key', 'search_result')->exists()) {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'search_result',
                'top_banner_image_path' => null,
                'top_banner_tablet_image_path' => null,
                'top_banner_mobile_image_path' => null,
                'top_banner_link_url' => null,
                'top_banner_link_new_tab' => false,
                'top_banner_alt_text' => null,
                'notification_bar_enabled' => false,
                'notification_slides' => json_encode([]),
                'hero_slides' => json_encode([]),
                'home_category_carousel' => null,
                'faq_see_more_label' => null,
                'faq_see_more_url' => null,
                'search_result_settings' => json_encode([
                    'empty_title' => '找不到符合條件的結果',
                    'empty_subtitle' => '請嘗試調整篩選條件或重設篩選。',
                    'sort_options' => [
                        ['value' => 'ranking', 'label' => '綜合排名'],
                    ],
                    'info_section' => [
                        'title' => 'xBirds 情報區',
                        'subtitle' => 'Your one-stop platform for vending machines, arcades and more.',
                        'see_more_label' => '查看更多',
                        'see_more_url' => '/blog',
                    ],
                    'guide_section' => [
                        'title' => 'xBirds 專屬攻略',
                        'subtitle' => 'Your one-stop platform for vending machines, arcades and more.',
                        'see_more_label' => '查看更多',
                        'see_more_url' => '/blog',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('site_page_layouts')->where('page_key', 'search_result')->delete();

        Schema::dropIfExists('category_top_rankings');

        Schema::table('category_filter_options', function (Blueprint $table) {
            $table->dropColumn(['is_carousel_featured', 'carousel_sort_order']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn([
                'listing_hero_image_path',
                'listing_hero_tablet_image_path',
                'listing_hero_mobile_image_path',
                'listing_hero_alt_text',
            ]);
        });

        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('search_result_settings');
        });
    }
};
