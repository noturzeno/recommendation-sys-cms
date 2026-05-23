<?php

use App\Http\Controllers\Admin\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Shops Routes
|--------------------------------------------------------------------------
|
| Listing and management for shops (category, label, address, hours, etc.).
|
*/

Route::prefix('shops')->name('admin.shops.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/create', [ShopController::class, 'create'])->name('create');
    Route::post('/', [ShopController::class, 'store'])->name('store');
    Route::get('/{shop}/reviews', [ShopController::class, 'reviewsIndex'])->name('reviews.index');
    Route::put('/{shop}/reviews/{review}', [ShopController::class, 'reviewUpdate'])->name('reviews.update');
    Route::get('/{shop}/promotions', [ShopController::class, 'promotionsIndex'])->name('promotions.index');
    Route::post('/{shop}/promotions', [ShopController::class, 'promotionStore'])->name('promotions.store');
    Route::put('/{shop}/promotions/{promotion}', [ShopController::class, 'promotionUpdate'])->name('promotions.update');
    Route::delete('/{shop}/promotions/{promotion}', [ShopController::class, 'promotionDestroy'])->name('promotions.destroy');
    Route::get('/{shop}', [ShopController::class, 'show'])->name('show');
    Route::get('/{shop}/edit', [ShopController::class, 'edit'])->name('edit');
    Route::put('/{shop}', [ShopController::class, 'update'])->name('update');
    Route::delete('/{shop}', [ShopController::class, 'destroy'])->name('destroy');
});
