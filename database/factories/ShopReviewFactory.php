<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Shop;
use App\Models\ShopReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShopReview>
 */
class ShopReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shop_id' => Shop::factory(),
            'customer_id' => Customer::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->optional(0.8)->paragraph(),
        ];
    }
}
