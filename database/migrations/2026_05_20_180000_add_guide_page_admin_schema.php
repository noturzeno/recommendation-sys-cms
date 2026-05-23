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
            $table->json('guide_settings')->nullable()->after('search_result_settings');
        });

        if (! DB::table('site_page_layouts')->where('page_key', 'guide')->exists()) {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'guide',
                'top_banner_image_path' => null,
                'top_banner_tablet_image_path' => null,
                'top_banner_mobile_image_path' => null,
                'top_banner_link_url' => null,
                'top_banner_link_new_tab' => false,
                'top_banner_alt_text' => 'xBirds 專屬攻略',
                'notification_bar_enabled' => false,
                'notification_slides' => json_encode([]),
                'hero_slides' => json_encode([]),
                'home_category_carousel' => null,
                'faq_see_more_label' => null,
                'faq_see_more_url' => null,
                'search_result_settings' => null,
                'guide_settings' => json_encode([
                    'featured_promos_section' => [
                        'title' => '精選優惠',
                        'subtitle' => null,
                        'see_more_label' => '查看更多',
                        'see_more_url' => '/coupons',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('site_page_layouts')->where('page_key', 'guide')->delete();

        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('guide_settings');
        });
    }
};
