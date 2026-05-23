<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogPostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds. Requires BlogCategoriesTableSeeder to have run first.
     */
    public function run(): void
    {
        $admins = User::where('role', 'admin')->pluck('id')->all();
        $categoryIds = BlogCategory::pluck('id')->all();

        if (empty($admins)) {
            $admins = [User::factory()->create()->id];
        }

        for ($i = 0; $i < 8; $i++) {
            BlogPost::factory()->create([
                'admin_id' => $admins[array_rand($admins)],
                'blog_category_id' => ! empty($categoryIds) ? $categoryIds[array_rand($categoryIds)] : null,
            ]);
        }
    }
}
