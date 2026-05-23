<?php

namespace Database\Seeders;

use App\Models\Popup;
use App\Models\User;
use Illuminate\Database\Seeder;

class PopupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = User::where('role', 'admin')->pluck('id');

        Popup::factory()->count(3)->create([
            'admin_id' => fake()->randomElement($admins),
        ]);
    }
}
