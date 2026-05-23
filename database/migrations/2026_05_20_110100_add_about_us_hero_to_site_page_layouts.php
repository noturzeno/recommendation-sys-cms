<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('site_page_layouts')->where('page_key', 'about_us')->exists()) {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'about_us',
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('site_page_layouts')->where('page_key', 'about_us')->delete();
    }
};
