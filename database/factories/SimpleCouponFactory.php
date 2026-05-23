<?php

namespace Database\Factories;

use App\Models\SimpleCoupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SimpleCoupon>
 */
class SimpleCouponFactory extends Factory
{
    protected $model = SimpleCoupon::class;

    public function definition(): array
    {
        $slug = 'coupon-'.fake()->unique()->slug(3);

        return [
            'title' => fake()->sentence(4),
            'short_description' => fake()->optional()->sentence(),
            'brand_name' => fake()->optional()->company(),
            'cta_type' => SimpleCoupon::CTA_LINK,
            'cta_label' => null,
            'slug' => $slug,
            'detail_url' => 'https://example.com/coupons/'.$slug,
            'thumbnail_image' => null,
            'content_html' => '<p>'.fake()->paragraph().'</p>',
            'expires_at' => now()->addMonth(),
            'status' => SimpleCoupon::STATUS_PUBLISHED,
            'sort_order' => 0,
            'is_featured' => false,
            'hit_score' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SimpleCoupon::STATUS_PUBLISHED,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SimpleCoupon::STATUS_DRAFT,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function ctaDisabled(): static
    {
        return $this->state(fn (array $attributes) => [
            'cta_type' => SimpleCoupon::CTA_DISABLED,
        ]);
    }
}
