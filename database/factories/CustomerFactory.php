<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => null,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_blacklisted' => false,
            'account_status' => 'active',
            'dob' => fake()->optional()->dateTimeBetween('-60 years', '-18 years'),
            'member_level' => fake()->randomElement(['bronze', 'silver', 'gold', 'platinum']),
            'timezone' => 'UTC',
            'language' => 'en',
            'preferences' => null,
            'compact_mode' => false,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Customer $customer) {
            $randomArea = DB::table('areas')->inRandomOrder()->first();
            if (! $randomArea) {
                return;
            }

            $district = DB::table('districts')->where('id', $randomArea->district_id)->first();
            if (! $district) {
                return;
            }

            $customer->update([
                'region_id' => $district->region_id,
                'district_id' => $randomArea->district_id,
                'area_id' => $randomArea->id,
            ]);
        });
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * @deprecated Use definition defaults; storefront customers have no invites in tests unless set explicitly.
     */
    public function invited(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_status' => 'invited',
        ]);
    }
}
