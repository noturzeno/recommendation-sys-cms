<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategoriesTableSeeder extends Seeder
{
    /**
     * Seed blog categories (English only).
     */
    public function run(): void
    {
        $categories = [
            ['name_en' => 'New Info', 'slug' => 'new-info', 'sort_order' => 0],
            ['name_en' => 'Points Reward', 'slug' => 'points-reward', 'sort_order' => 1],
            ['name_en' => 'Number of Offers', 'slug' => 'offers', 'sort_order' => 2],
            ['name_en' => 'Categories', 'slug' => 'categories', 'sort_order' => 3],
            ['name_en' => 'Platform Intro', 'slug' => 'platform-intro', 'sort_order' => 4],
            ['name_en' => 'Platform Info', 'slug' => 'platform-info', 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            BlogCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }
    }
}
