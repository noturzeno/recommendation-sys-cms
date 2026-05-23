<?php

namespace Database\Seeders;

use App\Models\MerchantProfile;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MerchantProfilesTableSeeder extends Seeder
{
    private const COUNT = 50;

    /**
     * Seed fifty merchant profile submissions (for admin list / QA).
     *
     * Requires `merchant_profiles` table. Run after `LocationsTableSeeder` if you need real regions.
     *
     *     php artisan db:seed --class=MerchantProfilesTableSeeder
     */
    public function run(): void
    {
        $regionIds = $this->regionIds();

        $requestTypes = MerchantProfile::requestTypeOptions();
        $triStates = MerchantProfile::triStateOptions();
        $adminStatuses = ['pending', 'reviewed', 'approved', 'rejected'];

        for ($i = 1; $i <= self::COUNT; $i++) {
            MerchantProfile::query()->create([
                'request_type' => $requestTypes[($i - 1) % count($requestTypes)],
                'name_tc' => '示範商戶 '.$i.' — '.fake()->company(),
                'name_en' => 'Demo Merchant '.$i.' — '.fake()->company(),
                'region_id' => $regionIds[array_rand($regionIds)],
                'address_tc' => fake()->streetAddress().', '.fake()->city(),
                'address_en' => fake()->streetAddress().', '.fake()->city(),
                'phone_primary' => fake()->numerify('2#######'),
                'phone_secondary' => fake()->boolean(30) ? fake()->numerify('9#######') : null,
                'phone_secondary_is_whatsapp' => fake()->boolean(20),
                'merchant_categories' => $this->sampleCategories(),
                'opening_hours' => MerchantProfile::defaultOpeningHours(),
                'other_info' => MerchantProfile::defaultOtherInfo(),
                'shop_front_image_path' => null,
                'account_banner_image_path' => null,
                'contact_name' => fake()->name(),
                'contact_email' => sprintf('merchant-seed-%d-%s@example.test', $i, bin2hex(random_bytes(4))),
                'is_owner_contact' => fake()->boolean(40),
                'contact_phone' => fake()->numerify('9#######'),
                'merchant_overview' => fake()->boolean(70) ? fake()->realText(200) : null,
                'online_booking_status' => $triStates[array_rand($triStates)],
                'online_booking_note' => fake()->boolean(30) ? fake()->sentence() : null,
                'accessibility_status' => $triStates[array_rand($triStates)],
                'accessibility_note' => null,
                'pet_friendly_status' => $triStates[array_rand($triStates)],
                'pet_friendly_note' => null,
                'sea_view_status' => $triStates[array_rand($triStates)],
                'sea_view_note' => null,
                'parking_status' => $triStates[array_rand($triStates)],
                'parking_note' => null,
                'interest_tags' => fake()->boolean(50) ? ['合作', '推廣', '廣告'] : [],
                'interest_other' => fake()->boolean(20) ? fake()->sentence() : null,
                'customer_tip' => fake()->boolean(40) ? fake()->realText(100) : null,
                'internal_note' => fake()->boolean(25) ? fake()->sentence() : null,
                'admin_status' => $adminStatuses[array_rand($adminStatuses)],
                'submitted_at' => Carbon::instance(fake()->dateTimeBetween('-90 days', 'now')),
            ]);
        }
    }

    /**
     * @return array<int, int>
     */
    private function regionIds(): array
    {
        $ids = Region::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        if ($ids !== []) {
            return $ids;
        }

        $region = Region::query()->create([
            'name' => 'Seeded Region',
            'slug' => 'seeded-region-'.uniqid(),
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return [$region->id];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sampleCategories(): array
    {
        $defaults = MerchantProfile::defaultMerchantCategories();
        // Enable first row for variety
        if (isset($defaults[0])) {
            $defaults[0]['enabled'] = true;
            $defaults[0]['types'] = ['電競', '娛樂'];
            $defaults[0]['quantity'] = (string) fake()->numberBetween(1, 20);
        }

        return $defaults;
    }
}
