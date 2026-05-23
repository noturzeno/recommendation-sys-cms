<?php

use App\Http\Controllers\Admin\PromotionLandingPageController;
use Illuminate\Support\Facades\Route;

Route::prefix('promotion-landings')
    ->name('admin.promotion_landings.')
    ->group(function () {
        Route::get('/', [PromotionLandingPageController::class, 'index'])->name('index');
        Route::get('/create', [PromotionLandingPageController::class, 'create'])->name('create');
        Route::post('/', [PromotionLandingPageController::class, 'store'])->name('store');
        Route::get('/{promotion_landing_page}/edit', [PromotionLandingPageController::class, 'edit'])->name('edit');
        Route::put('/{promotion_landing_page}', [PromotionLandingPageController::class, 'update'])->name('update');
        Route::delete('/{promotion_landing_page}', [PromotionLandingPageController::class, 'destroy'])->name('destroy');
    });
