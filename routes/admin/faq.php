<?php

use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('faq')->name('admin.faq.')->group(function () {
    Route::get('categories', [FaqCategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{faq_category}/edit', [FaqCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{faq_category}', [FaqCategoryController::class, 'update'])->name('categories.update');

    Route::get('items', [FaqItemController::class, 'index'])->name('items.index');
    Route::get('items/create', [FaqItemController::class, 'create'])->name('items.create');
    Route::post('items', [FaqItemController::class, 'store'])->name('items.store');
    Route::get('items/{faq_item}/edit', [FaqItemController::class, 'edit'])->name('items.edit');
    Route::put('items/{faq_item}', [FaqItemController::class, 'update'])->name('items.update');
    Route::delete('items/{faq_item}', [FaqItemController::class, 'destroy'])->name('items.destroy');
});
