<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Popup>
 */
class PopupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'admin_id' => User::factory()->admin(),
            'title_en' => fake()->sentence(4, false),
            'title_tc' => fake()->sentence(3, false),
            'content_en' => fake()->paragraph(),
            'content_tc' => fake()->paragraph(),
            'image_url' => fake()->optional(0.7)->imageUrl(400, 300, 'business'),
            'external_link' => fake()->optional(0.5)->url(),
            'start_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'end_date' => fake()->dateTimeBetween('now', '+3 months'),
            'is_active' => fake()->boolean(70),
        ];
    }
}
