<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table): void {
            $table->string('faq_see_more_label', 120)->nullable()->after('home_category_carousel');
            $table->string('faq_see_more_url', 500)->nullable()->after('faq_see_more_label');
        });

        if (! DB::table('site_page_layouts')->where('page_key', 'coupons')->exists()) {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'coupons',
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
        DB::table('site_page_layouts')->where('page_key', 'coupons')->delete();

        Schema::table('site_page_layouts', function (Blueprint $table): void {
            $table->dropColumn(['faq_see_more_label', 'faq_see_more_url']);
        });
    }
};
