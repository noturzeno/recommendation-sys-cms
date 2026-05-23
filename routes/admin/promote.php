<?php

use App\Http\Controllers\Admin\AdPlacementController;
use App\Http\Controllers\Admin\InviteBannerController;
use App\Http\Controllers\Admin\MailingController;
use App\Http\Controllers\Admin\PopupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Promotion Routes
|--------------------------------------------------------------------------
|
| Routes for managing promotional features like coupons, discounts,
| and marketing campaigns in the admin panel.
|
*/

Route::prefix('promote')->name('admin.promote.')->group(function () {
    // Popup Management Routes
    Route::prefix('popups')->name('popups.')->group(function () {
        // Main popup routes
        Route::get('/', [PopupController::class, 'index'])->name('index');
        Route::get('/create', [PopupController::class, 'create'])->name('create');
        Route::post('/', [PopupController::class, 'store'])->name('store');

        // Statistics route (must be before {popup} routes)
        Route::get('/statistics', [PopupController::class, 'statistics'])->name('statistics');

        // Individual popup routes
        Route::get('/{popup}', [PopupController::class, 'show'])->name('show');
        Route::get('/{popup}/edit', [PopupController::class, 'edit'])->name('edit');
        Route::put('/{popup}', [PopupController::class, 'update'])->name('update');
        Route::patch('/{popup}', [PopupController::class, 'update'])->name('update-patch');
        Route::delete('/{popup}', [PopupController::class, 'destroy'])->name('destroy');

        // Additional popup operations
        Route::patch('/{popup}/toggle-status', [PopupController::class, 'toggleStatus'])->name('toggle-status');

        // Bulk operations
        Route::post('/bulk-delete', [PopupController::class, 'bulkDelete'])->name('bulk-delete');
        Route::post('/bulk-toggle-status', [PopupController::class, 'bulkToggleStatus'])->name('bulk-toggle-status');

        // Order management
        Route::post('/update-order', [PopupController::class, 'updateOrder'])->name('update-order');
    });

    // Invite Banner Management Routes
    Route::prefix('invite-banners')->name('invite-banners.')->group(function () {
        // Main invite banner routes
        Route::get('/', [InviteBannerController::class, 'index'])->name('index');
        Route::get('/create', [InviteBannerController::class, 'create'])->name('create');
        Route::post('/', [InviteBannerController::class, 'store'])->name('store');

        // Statistics route (must be before {invite_banner} routes)
        Route::get('/statistics', [InviteBannerController::class, 'statistics'])->name('statistics');

        // Individual invite banner routes
        Route::get('/{invite_banner}', [InviteBannerController::class, 'show'])->name('show');
        Route::get('/{invite_banner}/edit', [InviteBannerController::class, 'edit'])->name('edit');
        // POST route for updates with file uploads (must come before PUT/PATCH to handle file uploads properly)
        Route::post('/{invite_banner}/update', [InviteBannerController::class, 'update'])->name('update-post');
        Route::put('/{invite_banner}', [InviteBannerController::class, 'update'])->name('update');
        Route::patch('/{invite_banner}', [InviteBannerController::class, 'update'])->name('update-patch');
        Route::delete('/{invite_banner}', [InviteBannerController::class, 'destroy'])->name('destroy');

        // Additional invite banner operations
        Route::patch('/{invite_banner}/toggle-status', [InviteBannerController::class, 'toggleStatus'])->name('toggle-status');

        // Bulk operations
        Route::post('/bulk-delete', [InviteBannerController::class, 'bulkDelete'])->name('bulk-delete');
        Route::post('/bulk-toggle-status', [InviteBannerController::class, 'bulkToggleStatus'])->name('bulk-toggle-status');

        // Order management
        Route::post('/update-order', [InviteBannerController::class, 'updateOrder'])->name('update-order');
    });

    // Display ad placements (Google AdSense + custom creatives per slot)
    Route::prefix('ad-placements')->name('ad-placements.')->group(function () {
        Route::get('/', [AdPlacementController::class, 'index'])->name('index');
        Route::post('/global-client', [AdPlacementController::class, 'updateGlobalClient'])->name('global-client.update');
        Route::get('/{adPlacement}/edit', [AdPlacementController::class, 'edit'])->name('edit');
        Route::put('/{adPlacement}', [AdPlacementController::class, 'update'])->name('update');
    });

    // Email Marketing Routes
    Route::prefix('mailing')->name('mailing.')->group(function () {
        // Main mailing routes
        Route::get('/', [MailingController::class, 'index'])->name('index');

        // User search and filtering
        Route::get('/users/search', [MailingController::class, 'searchUsers'])->name('users.search');
        Route::get('/users/filter', [MailingController::class, 'filterUsers'])->name('users.filter');

        // Email operations
        Route::post('/save-draft', [MailingController::class, 'saveDraft'])->name('save-draft');
        Route::post('/send-test', [MailingController::class, 'sendTest'])->name('send-test');
        Route::post('/send', [MailingController::class, 'send'])->name('send');

        // Statistics
        Route::get('/statistics', [MailingController::class, 'statistics'])->name('statistics');
    });

    // Future promotion routes can be added here
    // Route::prefix('discounts')->name('discounts.')->group(function () {
    //     // Discount management routes
    // });

    // Route::prefix('campaigns')->name('campaigns.')->group(function () {
    //     // Marketing campaign routes
    // });
});
