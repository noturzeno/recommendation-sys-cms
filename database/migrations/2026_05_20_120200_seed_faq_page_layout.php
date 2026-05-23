<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('site_page_layouts')->where('page_key', 'faq')->exists()) {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'faq',
                'top_banner_image_path' => null,
                'top_banner_tablet_image_path' => null,
                'top_banner_mobile_image_path' => null,
                'top_banner_link_url' => null,
                'top_banner_link_new_tab' => false,
                'top_banner_alt_text' => '常見問題',
                'notification_bar_enabled' => false,
                'notification_slides' => json_encode([]),
                'hero_slides' => json_encode([]),
                'home_category_carousel' => null,
                'faq_see_more_label' => null,
                'faq_see_more_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('site_page_layouts')->where('page_key', 'faq')->delete();
    }
};
