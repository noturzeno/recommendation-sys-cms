<?php

use App\Http\Controllers\CsrfTokenController;
use App\Http\Controllers\MerchantSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CSRF Token Refresh Route
|--------------------------------------------------------------------------
| This route allows clients to refresh their CSRF token when it expires.
| It should be accessible without authentication to handle token refresh
| during long sessions.
*/
Route::get('/csrf-token', [CsrfTokenController::class, 'refresh'])->name('csrf.token');

/*
|--------------------------------------------------------------------------
| Merchant Submission (Public)
|--------------------------------------------------------------------------
*/
Route::prefix('merchant-info')->name('merchant-submission.')->group(function () {
    Route::get('/', [MerchantSubmissionController::class, 'create'])->name('create');
    Route::post('/', [MerchantSubmissionController::class, 'store'])->name('store');
    Route::get('/thanks', [MerchantSubmissionController::class, 'thanks'])->name('thanks');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
include __DIR__.'/auth/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
include __DIR__.'/admin/index.php';

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
include __DIR__.'/customer/index.php';

/*
|--------------------------------------------------------------------------
| Onboarding Routes
|--------------------------------------------------------------------------
*/
include __DIR__.'/onboarding.php';

/*
|--------------------------------------------------------------------------
| Fallback Route - 404 Page
|--------------------------------------------------------------------------
| This route catches all unmatched routes and shows a 404 response.
| It should be placed at the very end to catch any routes that don't match.
*/
Route::fallback(function () {
    abort(404);
});
