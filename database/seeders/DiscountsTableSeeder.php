<?php

namespace Database\Seeders;

use App\Models\Discount;
use App\Models\User;
use Illuminate\Database\Seeder;

class DiscountsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = User::where('role', 'vendor')->pluck('id');

        foreach ($vendors as $vendorId) {
            Discount::factory()->count(rand(1, 3))->create([
                'vendor_id' => $vendorId,
            ]);
        }
    }
}
