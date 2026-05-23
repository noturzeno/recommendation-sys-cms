<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerShopFavorite;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerShopFavorite>
 */
class CustomerShopFavoriteFactory extends Factory
{
    protected $model = CustomerShopFavorite::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'shop_id' => Shop::factory(),
            'favorited_at' => now(),
        ];
    }
}
