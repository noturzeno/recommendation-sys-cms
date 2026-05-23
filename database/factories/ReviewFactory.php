<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Customer;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'course_id' => Course::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'content' => fake()->optional(0.8)->paragraph(),
            'emoji' => fake()->optional(0.3)->randomElement(['😊', '👍', '❤️', '🔥', '💯']),
            'is_approved' => fake()->boolean(70),
        ];
    }
}
