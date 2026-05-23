<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => fake()->randomElement(['admin', 'vendor']),
            'is_blacklisted' => fake()->boolean(10), // 10% chance of being blacklisted
            'account_status' => fake()->randomElement(['active', 'inactive', 'suspended']),
            'dob' => fake()->dateTimeBetween('-60 years', '-18 years'),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);
    }

    public function vendor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'vendor',
            'account_status' => 'active',
            'is_blacklisted' => false,
            'name' => $this->generateHongKongInstitutionName(),
        ])->afterCreating(function ($user) {
            // Get random location
            $randomArea = DB::table('areas')
                ->inRandomOrder()
                ->first();

            $regionId = null;
            $districtId = null;
            $areaId = null;

            if ($randomArea) {
                $areaId = $randomArea->id;
                $districtId = $randomArea->district_id;

                // Get district to get region_id
                $district = DB::table('districts')
                    ->where('id', $districtId)
                    ->first();

                if ($district) {
                    $regionId = $district->region_id;
                }
            }

            // Generate Hong Kong coordinates (latitude: 22.15-22.56, longitude: 113.83-114.41)
            $lat = fake()->optional(0.7)->randomFloat(8, 22.15, 22.56);
            $long = fake()->optional(0.7)->randomFloat(8, 113.83, 114.41);

            // Generate full address
            $fullAddress = fake()->optional(0.6)->address();

            // Generate reliable Google Map URL if coordinates exist
            // Format: https://www.google.com/maps?q=lat,long (most reliable format)
            $googleMapUrl = null;
            if ($lat && $long) {
                // Use the standard Google Maps query format which is the most reliable
                $googleMapUrl = 'https://www.google.com/maps?q='.$lat.','.$long.'&hl=en&z=15';
            }

            // Create user_vendors record
            DB::table('user_vendors')->insert([
                'user_id' => $user->id,
                'company_name' => $user->name, // Use the institution name as company name
                'company_address' => fake()->address(),
                'business_license' => fake()->optional(0.7)->numerify('BL#########'),
                'tax_id' => fake()->optional(0.7)->numerify('TAX#########'),
                'detail' => fake()->optional(0.5)->paragraph(),
                'website' => fake()->optional(0.6)->url(),
                'linkedin' => fake()->optional(0.4)->url(),
                'twitter' => fake()->optional(0.4)->url(),
                'instagram' => fake()->optional(0.4)->url(),
                'youtube' => fake()->optional(0.3)->url(),
                'bank_account_name' => fake()->optional(0.5)->name(),
                'bank_account_number' => fake()->optional(0.5)->numerify('##########'),
                'bank_name' => fake()->optional(0.5)->company(),
                'region_id' => $regionId,
                'district_id' => $districtId,
                'area_id' => $areaId,
                'lat' => $lat,
                'long' => $long,
                'google_map_url' => $googleMapUrl,
                'full_address' => $fullAddress,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Generate a Hong Kong institution name
     */
    private function generateHongKongInstitutionName(): string
    {
        $prefixes = [
            'Hong Kong', 'Kowloon', 'New Territories', 'Central', 'Wan Chai',
            'Causeway Bay', 'Tsim Sha Tsui', 'Mong Kok', 'Sha Tin', 'Tuen Mun',
            'Yuen Long', 'Tai Po', 'North Point', 'Kwun Tong', 'Tsuen Wan',
        ];

        $institutionTypes = [
            'Education Centre', 'Learning Centre', 'Training Centre', 'Academy',
            'Institute', 'School', 'Tutorial Centre', 'Study Centre', 'College',
            'Education Institute', 'Professional Training Centre', 'Skills Centre',
            'Development Centre', 'Education Hub', 'Learning Institute',
        ];

        $descriptors = [
            'International', 'Professional', 'Advanced', 'Elite', 'Premium',
            'Excellence', 'Quality', 'Modern', 'Future', 'Smart', 'Global',
            'Creative', 'Innovative', 'Dynamic', 'Success',
        ];

        // Randomly choose a pattern
        $pattern = fake()->numberBetween(1, 4);

        switch ($pattern) {
            case 1:
                // Pattern: [Descriptor] [Institution Type]
                return fake()->randomElement($descriptors).' '.fake()->randomElement($institutionTypes);

            case 2:
                // Pattern: [Location] [Institution Type]
                return fake()->randomElement($prefixes).' '.fake()->randomElement($institutionTypes);

            case 3:
                // Pattern: [Location] [Descriptor] [Institution Type]
                return fake()->randomElement($prefixes).' '.
                       fake()->randomElement($descriptors).' '.
                       fake()->randomElement($institutionTypes);

            case 4:
            default:
                // Pattern: [Descriptor] [Location] [Institution Type]
                return fake()->randomElement($descriptors).' '.
                       fake()->randomElement($prefixes).' '.
                       fake()->randomElement($institutionTypes);
        }
    }
}
