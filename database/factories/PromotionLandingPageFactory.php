<?php

namespace Database\Factories;

use App\Models\PromotionLandingPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromotionLandingPage>
 */
class PromotionLandingPageFactory extends Factory
{
    protected $model = PromotionLandingPage::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->sentence(3),
            'status' => PromotionLandingPage::STATUS_DRAFT,
            'published_at' => null,
            'meta_title' => null,
            'meta_description' => null,
            'blocks' => [],
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PromotionLandingPage::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
    }
}
