<?php

use App\Http\Controllers\Admin\SimpleCouponController;
use Illuminate\Support\Facades\Route;

Route::prefix('simple-coupons')
    ->name('admin.simple_coupons.')
    ->group(function () {
        Route::get('/', [SimpleCouponController::class, 'index'])->name('index');
        Route::get('/export', [SimpleCouponController::class, 'exportCsv'])->name('export');
        Route::get('/import/sample', [SimpleCouponController::class, 'downloadImportSample'])->name('import.sample');
        Route::post('/import', [SimpleCouponController::class, 'importCsv'])->name('import');
        Route::get('/create', [SimpleCouponController::class, 'create'])->name('create');
        Route::post('/', [SimpleCouponController::class, 'store'])->name('store');
        Route::get('/{simple_coupon}/edit', [SimpleCouponController::class, 'edit'])->name('edit');
        Route::put('/{simple_coupon}', [SimpleCouponController::class, 'update'])->name('update');
        Route::delete('/{simple_coupon}', [SimpleCouponController::class, 'destroy'])->name('destroy');
    });
