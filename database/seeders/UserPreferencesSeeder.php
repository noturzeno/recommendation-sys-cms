<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserPreferencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing users with default preferences if they don't have them set
        \App\Models\User::whereNull('timezone')
            ->orWhere('timezone', '')
            ->update([
                'timezone' => 'UTC',
                'language' => 'en',
                'date_format' => 'Y-m-d',
                'time_format' => '24h',
                'email_notifications' => true,
                'push_notifications' => true,
                'sms_notifications' => false,
                'theme' => 'light',
                'items_per_page' => 15,
                'auto_save' => true,
                'show_tooltips' => true,
                'compact_mode' => false,
            ]);
    }
}
