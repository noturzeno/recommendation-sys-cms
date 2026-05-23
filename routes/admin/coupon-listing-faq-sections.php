<?php

use App\Http\Controllers\Admin\CouponListingFaqSectionController;
use Illuminate\Support\Facades\Route;

Route::prefix('coupon-listing-faq-sections')
    ->name('admin.coupon_listing_faq_sections.')
    ->group(function () {
        Route::get('/', [CouponListingFaqSectionController::class, 'index'])->name('index');
        Route::get('/create', [CouponListingFaqSectionController::class, 'create'])->name('create');
        Route::post('/', [CouponListingFaqSectionController::class, 'store'])->name('store');
        Route::get('/{coupon_listing_faq_section}/edit', [CouponListingFaqSectionController::class, 'edit'])->name('edit');
        Route::put('/{coupon_listing_faq_section}', [CouponListingFaqSectionController::class, 'update'])->name('update');
        Route::delete('/{coupon_listing_faq_section}', [CouponListingFaqSectionController::class, 'destroy'])->name('destroy');
    });
