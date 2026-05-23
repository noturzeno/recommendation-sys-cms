<?php

namespace Database\Factories;

use App\Models\BlogPost;
use App\Models\Customer;
use App\Models\CustomerBlogPostFavorite;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerBlogPostFavorite>
 */
class CustomerBlogPostFavoriteFactory extends Factory
{
    protected $model = CustomerBlogPostFavorite::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'blog_post_id' => BlogPost::factory(),
            'favorited_at' => now(),
        ];
    }
}
