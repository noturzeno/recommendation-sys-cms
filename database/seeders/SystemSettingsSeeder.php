<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define default system settings
        $defaultSettings = [
            [
                'key' => 'maintenance_mode',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable maintenance mode for system updates',
            ],
            [
                'key' => 'email_notifications',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Send system alerts via email',
            ],
            [
                'key' => 'auto_backup',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Automatically backup system data',
            ],
            [
                'key' => 'security_logging',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Log all security events',
            ],
            [
                'key' => 'customer_login_email_enabled',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Allow storefront customers to sign in with email and password',
            ],
            [
                'key' => 'customer_login_google_enabled',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Allow Google sign-in for customers (when implemented)',
            ],
            [
                'key' => 'customer_login_facebook_enabled',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Allow Facebook sign-in for customers (when implemented)',
            ],
            [
                'key' => 'customer_login_phone_enabled',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Allow phone/OTP sign-in for customers (when implemented)',
            ],
        ];

        // Create or update settings
        foreach ($defaultSettings as $setting) {
            SystemSetting::set(
                $setting['key'],
                $setting['value'],
                $setting['type'],
                $setting['description']
            );
        }

        $this->command->info('System settings seeded successfully!');
    }
}
