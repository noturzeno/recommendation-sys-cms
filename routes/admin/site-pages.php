<?php

use App\Http\Controllers\Admin\SitePageLayoutController;
use Illuminate\Support\Facades\Route;

Route::prefix('page')->name('admin.page.')->group(function () {
    require __DIR__.'/about-us.php';
    Route::get('home', [SitePageLayoutController::class, 'editHome'])->name('home.edit');
    Route::put('home', [SitePageLayoutController::class, 'updateHome'])->name('home.update');

    Route::get('coupons', [SitePageLayoutController::class, 'editCoupons'])->name('coupons.edit');
    Route::put('coupons', [SitePageLayoutController::class, 'updateCoupons'])->name('coupons.update');

    Route::get('faq', [SitePageLayoutController::class, 'editFaq'])->name('faq.edit');
    Route::put('faq', [SitePageLayoutController::class, 'updateFaq'])->name('faq.update');

    Route::get('guide', [SitePageLayoutController::class, 'editGuide'])->name('guide.edit');
    Route::put('guide', [SitePageLayoutController::class, 'updateGuide'])->name('guide.update');

    Route::get('search-result', [SitePageLayoutController::class, 'editSearchResult'])->name('search-result.edit');
    Route::put('search-result', [SitePageLayoutController::class, 'updateSearchResult'])->name('search-result.update');

    Route::get('notifications/{pageKey}', [SitePageLayoutController::class, 'editNotifications'])->name('notifications.edit');
    Route::put('notifications/{pageKey}', [SitePageLayoutController::class, 'updateNotifications'])->name('notifications.update');

    Route::get('collaboration', [SitePageLayoutController::class, 'editCollaboration'])->name('collaboration.edit');
    Route::put('collaboration', [SitePageLayoutController::class, 'updateCollaboration'])->name('collaboration.update');

});
