<?php

use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Models\Customer;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Routes for user authentication, including login, registration, and
| password reset functionality.
|
*/

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/vendor-login', function () {
    return response()->json([
        'success' => false,
        'message' => 'Vendor portal login has been discontinued.',
    ], 410);
})->name('vendor.login');
Route::get('/letadminin', function () {
    return app(AuthController::class)->showLoginForm(request()->merge(['role' => 'admin']));
})->name('admin.login');

// Login API Routes
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('auth.logout');
Route::post('/check-admin-email', [AuthController::class, 'checkAdminEmail'])->name('auth.check.admin.email');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('customer.register');
Route::get('/vendor-register', [RegisterController::class, 'showVendorRegistrationForm'])->name('vendor.register');

// Registration API Routes
Route::post('/register', [RegisterController::class, 'registerCustomer'])->name('auth.register.customer');
Route::post('/vendor-register', [RegisterController::class, 'registerVendor'])->name('auth.register.vendor');

// Password Reset Routes
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// Admin Password Setup Routes (for newly created admin users)
Route::get('/admin/setup-password', [SystemController::class, 'showSetupPasswordForm'])->name('admin.setup-password');
Route::post('/admin/setup-password', [SystemController::class, 'setupPassword'])->name('admin.setup-password.submit');

// Profile Routes (Protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('auth.profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('auth.profile.update');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('auth.password.change');
});

// Email Verification Routes (admin User or storefront Customer)
Route::middleware(['auth:web,customer'])->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $account = $request->user();

        $request->fulfill();

        if ($account instanceof Customer && $account->account_status === 'invited') {
            $account->account_status = 'active';
            $account->save();
        }

        return redirect('/dashboard');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');
});
