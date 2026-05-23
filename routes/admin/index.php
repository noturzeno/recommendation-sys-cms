<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminSessionsController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\BugReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SystemActivityLogController;
use App\Http\Controllers\Admin\SystemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here are the admin routes for the application. All routes are prefixed
| with '/admin' and protected by admin role middleware.
|
*/

Route::prefix('admin')
    ->middleware(['custom.auth', 'role:super-admin|editor-admin|staff-admin', 'disable.cache'])
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');
        Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('admin.dashboard.export');

        Route::get('/filemanager', [FileManagerController::class, 'index'])->name('admin.filemanager.index');

        // Analytics
        Route::prefix('analytics')->name('admin.analytics.')->group(function () {
            Route::get('/', [AnalyticsController::class, 'index'])->name('index');
            Route::get('/export', [AnalyticsController::class, 'export'])->name('export');
        });

        // System Administration
        Route::prefix('system')->name('admin.system.')->group(function () {
            Route::get('/admin', [SystemController::class, 'index'])->name('admin.index');
            Route::get('/information', [SystemController::class, 'information'])->name('information');
            Route::get('/health', [SystemController::class, 'getSystemHealth'])->name('health');
            Route::get('/settings', [SystemController::class, 'getSettings'])->name('settings');
            Route::post('/settings', [SystemController::class, 'updateSettings'])->name('settings.update');
            Route::get('/export', [SystemController::class, 'exportSystemData'])->name('export');

            // Admin user management
            Route::post('/admin/create', [SystemController::class, 'createAdmin'])->name('admin.create');
            Route::get('/admin/users', [SystemController::class, 'getAdminUsersList'])->name('admin.users');
            Route::get('/admin/{id}', [SystemController::class, 'getAdminUser'])->name('admin.show');
            Route::put('/admin/{id}', [SystemController::class, 'updateAdmin'])->name('admin.update');

            // Sessions Management
            Route::prefix('sessions')->name('sessions.')->middleware(['can:view user sessions'])->group(function () {
                Route::get('/', [AdminSessionsController::class, 'index'])->name('index');

                // API routes for sessions data
                Route::prefix('api')->group(function () {
                    Route::get('/', [AdminSessionsController::class, 'getSessions'])->name('api.index');
                    Route::get('/statistics', [AdminSessionsController::class, 'getStatistics'])->name('api.statistics');
                    Route::get('/active-count', [AdminSessionsController::class, 'getActiveSessionsCount'])->name('api.active-count');
                    Route::get('/export', [AdminSessionsController::class, 'export'])->name('api.export');
                    Route::get('/user/{userId}', [AdminSessionsController::class, 'getUserSessions'])->name('api.user');
                    Route::get('/{sessionId}', [AdminSessionsController::class, 'show'])->name('api.show');
                    Route::post('/{sessionId}/force-logout', [AdminSessionsController::class, 'forceLogout'])->name('api.force-logout');
                });
            });

            // Role Management
            Route::prefix('roles')->name('roles.')->group(function () {
                Route::get('/', [RolePermissionController::class, 'index'])->name('index');
                Route::get('/create', [RolePermissionController::class, 'create'])->name('create');
                Route::post('/', [RolePermissionController::class, 'store'])->name('store');

                // Role model binding routes
                Route::get('/{role}', [RolePermissionController::class, 'show'])->name('show');
                Route::get('/{role}/edit', [RolePermissionController::class, 'edit'])->name('edit');
                Route::put('/{role}', [RolePermissionController::class, 'update'])->name('update');
                Route::delete('/{role}', [RolePermissionController::class, 'destroy'])->name('destroy');

                // Role users by name (not model binding)
                Route::get('/users/{roleName}', [RolePermissionController::class, 'roleUsers'])->name('users');

                // Role assignment routes
                Route::get('/assign', [RolePermissionController::class, 'assign'])->name('assign');
                Route::post('/assign', [RolePermissionController::class, 'assignRole'])->name('assign.store');
                Route::delete('/remove', [RolePermissionController::class, 'removeRole'])->name('remove');
            });

            // Permission Management
            Route::prefix('permissions')->name('permissions.')->group(function () {
                Route::get('/', [RolePermissionController::class, 'permissionsIndex'])->name('index');
                Route::post('/sync', [RolePermissionController::class, 'syncPermissions'])->name('sync');
            });

            // System Activity Log
            Route::prefix('activity-log')->name('activity-log.')->group(function () {
                Route::get('/', [SystemActivityLogController::class, 'index'])->name('index');

                // API routes for activity log data
                Route::prefix('api')->name('api.')->group(function () {
                    Route::get('/', [SystemActivityLogController::class, 'getActivityLog'])->name('index');
                });
            });
        });

        // Bug Reports
        Route::post('/bug-reports', [BugReportController::class, 'store'])->name('admin.bug-reports.store');

        // Admin Profile Management
        Route::prefix('account')->name('admin.account.')->group(function () {
            Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
            Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
            Route::post('/verify-password', [AdminProfileController::class, 'verifyCurrentPassword'])->name('verify-password');
            Route::post('/change-password', [AdminProfileController::class, 'changePassword'])->name('change-password');
            Route::post('/profile-image', [AdminProfileController::class, 'updateProfileImage'])->name('profile-image.update');
            Route::delete('/profile-image', [AdminProfileController::class, 'deleteProfileImage'])->name('profile-image.delete');
            Route::post('/force-logout-others', [AdminProfileController::class, 'forceLogoutOtherSessions'])->name('force-logout-others');

            // Preferences routes
            Route::get('/preferences', [AdminProfileController::class, 'preferences'])->name('preferences');
            Route::put('/preferences', [AdminProfileController::class, 'updatePreferences'])->name('preferences.update');
            Route::post('/preferences/reset', [AdminProfileController::class, 'resetPreferences'])->name('preferences.reset');

            // Activity Log routes
            Route::get('/activity-log', [AdminProfileController::class, 'activityLog'])->name('activity-log');

            // API routes for profile data
            Route::prefix('api')->name('api.')->group(function () {
                Route::get('/profile', [AdminProfileController::class, 'getProfile'])->name('profile');
                Route::get('/activity-log', [AdminProfileController::class, 'getActivityLog'])->name('activity-log');
            });
        });

        // Include modular route files (categories before cms so it registers even if cms fails)
        require __DIR__.'/users.php';
        require __DIR__.'/categories.php';
        require __DIR__.'/shops.php';
        require __DIR__.'/cms.php';
        require __DIR__.'/site-pages.php';
        require __DIR__.'/merchant-profiles.php';
        require __DIR__.'/promotion-landings.php';
        require __DIR__.'/simple-coupons.php';
        require __DIR__.'/coupon-listing-faq-sections.php';
        require __DIR__.'/faq.php';
        require __DIR__.'/promote.php';
        require __DIR__.'/onboarding.php';
        require __DIR__.'/api.php';
    });
