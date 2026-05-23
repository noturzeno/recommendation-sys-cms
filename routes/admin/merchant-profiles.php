<?php

use App\Http\Controllers\Admin\MerchantProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('merchant-profiles')
    ->name('admin.merchant-profiles.')
    ->group(function () {
        Route::get('/', [MerchantProfileController::class, 'index'])->name('index');
        Route::get('/{merchantProfile}', [MerchantProfileController::class, 'show'])->name('show');
    });
