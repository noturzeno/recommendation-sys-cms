<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Discount>
 */
class DiscountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['percentage', 'fixed']);

        return [
            'vendor_id' => User::factory()->vendor(),
            'type' => $type,
            'value' => $type === 'percentage' ? fake()->numberBetween(5, 50) : fake()->numberBetween(10, 100),
            'min_order_amount' => fake()->optional(0.7)->randomFloat(2, 50, 500),
            'start_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'expiration_date' => fake()->dateTimeBetween('now', '+6 months'),
        ];
    }
}
