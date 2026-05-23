<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryListingPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Categories & Related Data Routes
|--------------------------------------------------------------------------
|
| Listing and management for categories, category groups, filter options,
| and related shop data.
|
*/

Route::prefix('categories')->name('admin.categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::post('/reorder', [CategoryController::class, 'reorder'])->name('reorder');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::get('/{category}/listing-page', [CategoryListingPageController::class, 'edit'])->name('listing-page.edit');
    Route::put('/{category}/listing-page', [CategoryListingPageController::class, 'update'])->name('listing-page.update');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
});
