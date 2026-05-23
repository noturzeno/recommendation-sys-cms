<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions based on current modules and codebase structure
        $permissions = [
            // Dashboard & Analytics
            'view admin dashboard',
            'view analytics',
            'export dashboard data',

            // User Management
            'manage users',
            'manage customers',
            'suspend users',
            'blacklist users',
            'view user activity log',

            // Marketing & Promote
            'manage marketing',
            'manage popups',
            'manage mailing',
            'send marketing emails',
            'view marketing activity log',
            'view popup activity log',

            // Content Management
            'manage content',
            'manage blog posts',
            'publish blog posts',
            'manage contact submissions',
            'view blog activity log',
            'view contact submission activity log',

            // CMS (Content Management System)
            'manage cms',
            'manage cms pages',
            'publish cms pages',
            'manage cms templates',
            'use cms builder',
            'view cms activity log',

            // Reviews - Granular permissions
            'view reviews',
            'view pending reviews',
            'view approved reviews',
            'view rejected reviews',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'approve reviews',
            'unapprove reviews',
            'reject reviews',
            'bulk approve reviews',
            'bulk reject reviews',
            'view review activity log',

            // System Settings & Administration
            'manage system settings',
            'manage admins',
            'create admins',
            'edit admins',
            'delete admins',
            'view user sessions',
            'manage user sessions',
            'force logout sessions',
            'manage roles',
            'manage permissions',
            'assign roles',
            'view activity logs',
            'view system information',
            'export system data',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create roles and assign permissions

        // Customer Role - No permissions (uses separate portal)
        $customerRole = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        // Vendor Role - No permissions (uses separate portal)
        $vendorRole = Role::firstOrCreate([
            'name' => 'vendor',
            'guard_name' => 'web',
        ]);

        // Super Admin Role - Full access to everything
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);

        $superAdminPermissions = [
            // Dashboard & Analytics - Full access
            'view admin dashboard',
            'view analytics',
            'export dashboard data',

            // User Management - Full access
            'manage users',
            'manage customers',
            'suspend users',
            'blacklist users',
            'view user activity log',

            // Marketing & Promote - Full access
            'manage marketing',
            'manage popups',
            'manage mailing',
            'send marketing emails',
            'view marketing activity log',
            'view popup activity log',

            // Content Management - Full access
            'manage content',
            'manage blog posts',
            'publish blog posts',
            'manage contact submissions',
            'view blog activity log',
            'view contact submission activity log',

            // CMS - Full access
            'manage cms',
            'manage cms pages',
            'publish cms pages',
            'manage cms templates',
            'use cms builder',
            'view cms activity log',

            // Reviews - Full access
            'view reviews',
            'view pending reviews',
            'view approved reviews',
            'view rejected reviews',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'approve reviews',
            'unapprove reviews',
            'reject reviews',
            'bulk approve reviews',
            'bulk reject reviews',
            'view review activity log',

            // System Settings - Full access (only super-admin has this)
            'manage system settings',
            'manage admins',
            'create admins',
            'edit admins',
            'delete admins',
            'view user sessions',
            'manage user sessions',
            'force logout sessions',
            'manage roles',
            'manage permissions',
            'assign roles',
            'view activity logs',
            'view system information',
            'export system data',
        ];

        $superAdminRole->syncPermissions($superAdminPermissions);

        // Editor Admin Role - Content-focused, no system settings access
        $editorAdminRole = Role::firstOrCreate([
            'name' => 'editor-admin',
            'guard_name' => 'web',
        ]);

        $editorAdminPermissions = [
            // Dashboard & Analytics
            'view admin dashboard',
            'view analytics',

            // User Management - View only
            'manage users',
            'manage customers',
            'view user activity log',

            // Marketing & Promote - Full access
            'manage marketing',
            'manage popups',
            'manage mailing',
            'send marketing emails',
            'view marketing activity log',
            'view popup activity log',

            // Content Management - Full access
            'manage content',
            'manage blog posts',
            'publish blog posts',
            'manage contact submissions',
            'view blog activity log',
            'view contact submission activity log',

            // CMS - Full access
            'manage cms',
            'manage cms pages',
            'publish cms pages',
            'manage cms templates',
            'use cms builder',
            'view cms activity log',

            // Reviews - Full access
            'view reviews',
            'view pending reviews',
            'view approved reviews',
            'view rejected reviews',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'approve reviews',
            'unapprove reviews',
            'reject reviews',
            'bulk approve reviews',
            'bulk reject reviews',
            'view review activity log',
        ];

        $editorAdminRole->syncPermissions($editorAdminPermissions);

        // Staff Admin Role - Limited operational access
        $staffAdminRole = Role::firstOrCreate([
            'name' => 'staff-admin',
            'guard_name' => 'web',
        ]);

        $staffAdminPermissions = [
            // Dashboard & Analytics
            'view admin dashboard',
            'view analytics',

            // User Management - View only
            'manage users',
            'manage customers',
            'view user activity log',

            // Reviews - Full management access
            'view reviews',
            'view pending reviews',
            'view approved reviews',
            'view rejected reviews',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'approve reviews',
            'unapprove reviews',
            'reject reviews',
            'bulk approve reviews',
            'bulk reject reviews',
            'view review activity log',

            // Content Management - View contact submissions
            'manage contact submissions',
            'view contact submission activity log',
        ];

        $staffAdminRole->syncPermissions($staffAdminPermissions);

        $this->command->info('Roles and permissions seeded successfully using Spatie Laravel Permission!');
        $this->command->info('Created '.count($permissions).' permissions');
        $this->command->info('Created 4 roles: customer, super-admin, editor-admin, staff-admin');
        $this->command->info('Customer role has no permissions (separate portal)');
        $this->command->info('Super-admin: Full access to all modules including system settings');
        $this->command->info('Editor-admin: Content-focused access (content, CMS, marketing, reviews) without system settings');
        $this->command->info('Staff-admin: Limited operational access (dashboard, reviews, contact submissions)');
        $this->command->info('');
        $this->command->info('Enhanced permissions include:');
        $this->command->info('  - Reviews: granular status views, bulk approve/reject, unapprove functionality');
    }
}
