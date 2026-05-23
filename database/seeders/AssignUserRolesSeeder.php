<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AssignUserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assign Spatie roles to admin and vendor `users` rows only.
        // Storefront customers live in `customers` and do not use Spatie on `User`.
        $users = User::all();

        $superAdminCount = 0;
        $editorAdminCount = 0;
        $staffAdminCount = 0;
        $vendorCount = 0;

        foreach ($users as $user) {
            $user->syncRoles([]);

            switch ($user->role) {
                case 'admin':
                    if ($user->email == 'super@admin.com' || $user->email == 'laramaster@visibleone.com') {
                        $user->assignRole('super-admin');
                        $superAdminCount++;
                        $this->command->info("✓ Assigned super-admin role to: {$user->email}");
                    } elseif ($user->email == 'editor@admin.com') {
                        $user->assignRole('editor-admin');
                        $editorAdminCount++;
                        $this->command->info("✓ Assigned editor-admin role to: {$user->email}");
                    } elseif ($user->email == 'staff@admin.com') {
                        $user->assignRole('staff-admin');
                        $staffAdminCount++;
                        $this->command->info("✓ Assigned staff-admin role to: {$user->email}");
                    }
                    break;

                case 'vendor':
                    $user->assignRole('vendor');
                    $vendorCount++;
                    $this->command->info("✓ Assigned vendor role to: {$user->email}");
                    break;

                default:
                    break;
            }
        }

        $this->command->info('');
        $this->command->info('=== User Role Assignment Summary ===');
        $this->command->info("Super-admin users: {$superAdminCount}");
        $this->command->info("Editor-admin users: {$editorAdminCount}");
        $this->command->info("Staff-admin users: {$staffAdminCount}");
        $this->command->info("Vendor users: {$vendorCount}");
        $processed = $superAdminCount + $editorAdminCount + $staffAdminCount + $vendorCount;
        $this->command->info("Total users with Spatie roles assigned: {$processed}");
        $this->command->info('');
        $this->command->info('✅ model_has_roles updated for admin and vendor accounts');
    }
}
