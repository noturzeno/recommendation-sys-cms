<?php

use App\Http\Controllers\Admin\AnalyticsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Analytics Routes
|--------------------------------------------------------------------------
|
| Routes for managing analytics, revenue reports, and trends
| in the admin panel. All routes are prefixed with '/admin/analytics'.
|
*/

Route::prefix('analytics')->name('admin.analytics.')->group(function () {
    // Revenue Analytics
    Route::get('revenue', [AnalyticsController::class, 'revenue'])->name('revenue');
    Route::get('revenue/export', [AnalyticsController::class, 'exportRevenue'])->name('revenue.export');

    // Reports
    Route::get('reports', [AnalyticsController::class, 'reports'])->name('reports');
    Route::get('reports/generate', [AnalyticsController::class, 'generateReport'])->name('reports.generate');
    Route::get('reports/{report}/download', [AnalyticsController::class, 'downloadReport'])->name('reports.download');

    // Trends
    Route::get('trends', [AnalyticsController::class, 'trends'])->name('trends');
    Route::get('trends/data', [AnalyticsController::class, 'getTrendsData'])->name('trends.data');

    // Dashboard Analytics
    Route::get('dashboard', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    Route::get('performance', [AnalyticsController::class, 'performance'])->name('performance');
});
