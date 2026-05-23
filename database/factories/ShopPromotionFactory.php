<?php

namespace Database\Factories;

use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShopPromotion>
 */
class ShopPromotionFactory extends Factory
{
    protected $model = \App\Models\ShopPromotion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shop_id' => Shop::factory(),
            'title' => fake()->catchPhrase(),
            'banner_url' => fake()->optional(0.7)->imageUrl(600, 200, 'business'),
            'expiry_date' => fake()->dateTimeBetween('now', '+3 months'),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
