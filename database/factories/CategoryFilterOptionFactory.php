<?php

namespace Database\Factories;

use App\Models\CategoryGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CategoryFilterOption>
 */
class CategoryFilterOptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => CategoryGroup::factory(),
            'label' => fake()->word(),
            'thumbnail_url' => fake()->optional(0.6)->imageUrl(64, 64, 'icons'),
            'is_active' => fake()->boolean(90),
        ];
    }
}
