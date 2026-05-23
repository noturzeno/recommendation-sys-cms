<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserLoginSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserLoginSession>
 */
class UserLoginSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $deviceTypes = ['desktop', 'mobile', 'tablet'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Opera'];
        $operatingSystems = ['Windows 10', 'Windows 11', 'macOS', 'Linux', 'Android', 'iOS'];
        $countries = ['United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'France'];
        $cities = ['New York', 'London', 'Toronto', 'Sydney', 'Berlin', 'Paris'];

        return [
            'user_id' => User::factory(),
            'customer_id' => null,
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'device_type' => $this->faker->randomElement($deviceTypes),
            'browser' => $this->faker->randomElement($browsers),
            'operating_system' => $this->faker->randomElement($operatingSystems),
            'country' => $this->faker->randomElement($countries),
            'city' => $this->faker->randomElement($cities),
            'login_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'logout_at' => $this->faker->optional(0.7)->dateTimeBetween('-29 days', 'now'),
            'last_activity_at' => $this->faker->dateTimeBetween('-29 days', 'now'),
            'is_active' => $this->faker->boolean(30), // 30% chance of being active
            'session_id' => $this->faker->uuid(),
            'additional_data' => [
                'login_method' => 'web',
                'remember_me' => $this->faker->boolean(),
                'referer' => $this->faker->optional()->url(),
            ],
        ];
    }
}
