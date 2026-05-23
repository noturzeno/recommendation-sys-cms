<?php

use App\Models\SitePageLayout;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->json('home_settings')->nullable()->after('guide_settings');
        });

        $defaults = SitePageLayout::defaultHomeSettings();
        $carouselDefaults = SitePageLayout::defaultHomeCategoryCarousel();

        $homeRow = DB::table('site_page_layouts')->where('page_key', 'home')->first();

        if ($homeRow) {
            $carousel = $homeRow->home_category_carousel
                ? json_decode($homeRow->home_category_carousel, true)
                : null;
            if (! is_array($carousel) || ($carousel['title'] ?? '') === '') {
                $carousel = $carouselDefaults;
            }

            DB::table('site_page_layouts')
                ->where('page_key', 'home')
                ->update([
                    'home_settings' => json_encode($defaults),
                    'home_category_carousel' => json_encode($carousel),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('site_page_layouts')->insert([
                'page_key' => 'home',
                'top_banner_image_path' => null,
                'top_banner_tablet_image_path' => null,
                'top_banner_mobile_image_path' => null,
                'top_banner_link_url' => null,
                'top_banner_link_new_tab' => false,
                'top_banner_alt_text' => null,
                'notification_bar_enabled' => false,
                'notification_slides' => json_encode([]),
                'hero_slides' => json_encode([]),
                'home_category_carousel' => json_encode($carouselDefaults),
                'faq_see_more_label' => null,
                'faq_see_more_url' => null,
                'search_result_settings' => null,
                'guide_settings' => null,
                'home_settings' => json_encode($defaults),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('home_settings');
        });
    }
};
