<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6, false);

        return [
            'admin_id' => User::factory(),
            'blog_category_id' => null,
            'title_en' => $title,
            'title_tc' => fake()->sentence(4, false),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'excerpt_en' => fake()->sentence(12),
            'excerpt_tc' => fake()->sentence(10),
            'content_en' => '<p>'.implode('</p><p>', fake()->paragraphs(4)).'</p>',
            'content_tc' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'image_url' => fake()->imageUrl(800, 400, 'business'),
            'featured_image_url' => fake()->optional(0.6)->imageUrl(1200, 600, 'business'),
            'meta_title_en' => $title.' | Blog',
            'meta_title_tc' => fake()->sentence(3, false),
            'meta_description_en' => fake()->sentence(20),
            'meta_description_tc' => fake()->sentence(15),
            'meta_image' => fake()->imageUrl(1200, 630, 'business'),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-6 months', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'published', 'published']),
            'views_count' => fake()->numberBetween(0, 5000),
            'likes_count' => fake()->numberBetween(0, 200),
            'is_featured' => fake()->boolean(20),
            'is_sponsored' => fake()->boolean(10),
            'show_promotion' => true,
            'promo_highlights' => fake()->optional(0.4)->randomElement([
                ['9 折起優惠', '免費送優惠券 (價值$100)'],
                ['限時優惠'],
            ]),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
