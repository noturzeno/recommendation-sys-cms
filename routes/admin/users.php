<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin User Management Routes
|--------------------------------------------------------------------------
|
| Routes for managing users, vendors, and customers in the admin panel.
| All routes are prefixed with '/admin/users' and protected by admin middleware.
|
*/

Route::prefix('users')->name('admin.users.')->group(function () {

    // Customers Management
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::post('bulk-delete', [CustomerController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('import/sample', [CustomerController::class, 'importSample'])->name('import.sample');
        Route::post('import', [CustomerController::class, 'import'])->name('import');
        Route::get('{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('{customer}', [CustomerController::class, 'destroy'])->name('destroy');
        Route::patch('{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('{customer}/send-verification', [CustomerController::class, 'sendVerificationEmail'])->name('send-verification');
    });

    // General Users
    Route::resource('/', UserController::class)->parameters(['' => 'user']);
    Route::patch('{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
    Route::delete('{user}/blacklist', [UserController::class, 'blacklist'])->name('blacklist');
    Route::patch('{user}/unblacklist', [UserController::class, 'unblacklist'])->name('unblacklist');

    // User Status Routes
    Route::get('pending', [UserController::class, 'pending'])->name('pending');
});
