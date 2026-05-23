<?php

use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Onboarding Routes
|--------------------------------------------------------------------------
|
| Routes for managing onboarding flows in the admin panel.
| Prefix: /admin/onboarding
|
*/

Route::prefix('onboarding')->name('admin.onboarding.')->group(function () {
    Route::get('/', [OnboardingController::class, 'index'])->name('index');
    Route::get('/flows', [OnboardingController::class, 'flows'])->name('flows');
    Route::get('/users', [OnboardingController::class, 'users'])->name('users');
    Route::post('/flows/{flow}/reset-all', [OnboardingController::class, 'resetAllUsers'])->name('flows.reset-all');
});
