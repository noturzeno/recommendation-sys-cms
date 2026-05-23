<?php

namespace Database\Factories;

use App\Models\SitePageLayout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SitePageLayout>
 */
class SitePageLayoutFactory extends Factory
{
    protected $model = SitePageLayout::class;

    public function definition(): array
    {
        return [
            'page_key' => fake()->unique()->slug(2),
            'top_banner_image_path' => null,
            'top_banner_tablet_image_path' => null,
            'top_banner_mobile_image_path' => null,
            'top_banner_link_url' => null,
            'top_banner_link_new_tab' => false,
            'top_banner_alt_text' => null,
            'notification_bar_enabled' => false,
            'notification_slides' => [],
            'hero_slides' => [],
            'home_category_carousel' => null,
        ];
    }
}
