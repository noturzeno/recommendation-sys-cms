<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin API Routes
|--------------------------------------------------------------------------
|
| AJAX API routes for admin panel functionality including search endpoints
| and dashboard data. All routes are prefixed with '/admin/api'.
|
*/

Route::prefix('api')->name('admin.api.')->group(function () {
    // Search endpoints
    Route::get('users/search', [UserController::class, 'search'])->name('users.search');
    Route::get('users/filter', [UserController::class, 'filter'])->name('users.filter');

    // Dashboard data endpoints
    Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('dashboard/charts', [DashboardController::class, 'getChartData'])->name('dashboard.charts');
});
