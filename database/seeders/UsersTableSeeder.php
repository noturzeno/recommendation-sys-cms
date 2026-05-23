<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create specific admin users
        $laramaster = User::create([
            'name' => 'Laramaster',
            'email' => 'laramaster@visibleone.com',
            'password' => Hash::make('LaraTe@m'),
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        $editorAdmin = User::create([
            'name' => 'Editor Admin',
            'email' => 'editor@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        $staffAdmin = User::create([
            'name' => 'Staff Admin',
            'email' => 'staff@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        // Create storefront customers (`customers` table)
        Customer::factory()->count(50)->create();

        // Update existing customers with NULL locations
        $this->updateExistingLocationData();
    }

    /**
     * Update existing customers that have NULL location data
     */
    private function updateExistingLocationData(): void
    {
        // Get random location
        $randomArea = DB::table('areas')
            ->inRandomOrder()
            ->first();

        if (! $randomArea) {
            return; // No locations available
        }

        $areaId = $randomArea->id;
        $districtId = $randomArea->district_id;

        // Get district to get region_id
        $district = DB::table('districts')
            ->where('id', $districtId)
            ->first();

        if (! $district) {
            return;
        }

        $regionId = $district->region_id;

        // Update storefront customers missing location data
        $customersWithNullLocations = Customer::query()
            ->where(function ($query) {
                $query->whereNull('region_id')
                    ->orWhereNull('district_id')
                    ->orWhereNull('area_id');
            })
            ->get();

        foreach ($customersWithNullLocations as $cust) {
            $randomArea = DB::table('areas')
                ->inRandomOrder()
                ->first();

            if ($randomArea) {
                $district = DB::table('districts')
                    ->where('id', $randomArea->district_id)
                    ->first();

                if ($district) {
                    $cust->update([
                        'region_id' => $district->region_id,
                        'district_id' => $randomArea->district_id,
                        'area_id' => $randomArea->id,
                    ]);
                }
            }
        }
    }
}
