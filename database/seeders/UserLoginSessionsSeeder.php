<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserLoginSessionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample login sessions for testing
        \App\Models\UserLoginSession::factory()->count(20)->create();

        $this->command->info('Created 20 sample login sessions');
    }
}
