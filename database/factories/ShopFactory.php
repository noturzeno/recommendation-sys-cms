<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shop>
 */
class ShopFactory extends Factory
{
    protected $model = Shop::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'label' => fake()->company(),
            'address' => fake()->optional(0.8)->address(),
            'business_hours' => fake()->optional(0.7)->randomElement(['9:00-18:00', '10:00-22:00', '24 hours', 'Mon-Fri 9-6']),
            'google_map_url' => fake()->optional(0.6)->url(),
            'rating_avg' => fake()->randomFloat(2, 1, 5),
            'is_active' => fake()->boolean(90),
        ];
    }
}
