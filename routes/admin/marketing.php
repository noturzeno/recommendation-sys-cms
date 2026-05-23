<?php

use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\PopupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Marketing Routes
|--------------------------------------------------------------------------
|
| Routes for managing marketing campaigns, discounts, and promotional content
| in the admin panel. All routes are prefixed with '/admin/marketing'.
|
*/

Route::prefix('marketing')->name('admin.marketing.')->group(function () {
    // Campaigns
    Route::prefix('campaigns')->name('campaigns.')->group(function () {
        Route::resource('/', CampaignController::class)->parameters(['' => 'campaign']);
        Route::patch('{campaign}/toggle-status', [CampaignController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('{campaign}/launch', [CampaignController::class, 'launch'])->name('launch');
        Route::patch('{campaign}/pause', [CampaignController::class, 'pause'])->name('pause');
        Route::get('{campaign}/analytics', [CampaignController::class, 'analytics'])->name('analytics');
        Route::post('{campaign}/duplicate', [CampaignController::class, 'duplicate'])->name('duplicate');
    });

    // Discounts (referencing existing ecommerce discounts)
    Route::get('discounts', [DiscountController::class, 'index'])->name('discounts');
    Route::get('discounts/create', [DiscountController::class, 'create'])->name('discounts.create');
    Route::post('discounts', [DiscountController::class, 'store'])->name('discounts.store');
    Route::get('discounts/{discount}', [DiscountController::class, 'show'])->name('discounts.show');
    Route::get('discounts/{discount}/edit', [DiscountController::class, 'edit'])->name('discounts.edit');
    Route::put('discounts/{discount}', [DiscountController::class, 'update'])->name('discounts.update');
    Route::delete('discounts/{discount}', [DiscountController::class, 'destroy'])->name('discounts.destroy');

    // Popups (referencing existing CMS popups)
    Route::get('popups', [PopupController::class, 'index'])->name('popups');
    Route::get('popups/create', [PopupController::class, 'create'])->name('popups.create');
    Route::post('popups', [PopupController::class, 'store'])->name('popups.store');
    Route::get('popups/{popup}', [PopupController::class, 'show'])->name('popups.show');
    Route::get('popups/{popup}/edit', [PopupController::class, 'edit'])->name('popups.edit');
    Route::put('popups/{popup}', [PopupController::class, 'update'])->name('popups.update');
    Route::delete('popups/{popup}', [PopupController::class, 'destroy'])->name('popups.destroy');
});
