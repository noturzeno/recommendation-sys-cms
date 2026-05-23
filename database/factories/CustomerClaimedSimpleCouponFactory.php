<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerClaimedSimpleCoupon;
use App\Models\SimpleCoupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerClaimedSimpleCoupon>
 */
class CustomerClaimedSimpleCouponFactory extends Factory
{
    protected $model = CustomerClaimedSimpleCoupon::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'simple_coupon_id' => SimpleCoupon::factory(),
            'claimed_at' => now(),
            'voided_at' => null,
            'not_applicable_reason' => null,
        ];
    }

    public function voided(?string $reason = null): static
    {
        return $this->state(fn (array $attributes) => [
            'voided_at' => now(),
            'not_applicable_reason' => $reason ?? 'voided_for_test',
        ]);
    }
}
