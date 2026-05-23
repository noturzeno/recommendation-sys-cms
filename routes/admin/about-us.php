<?php

use App\Http\Controllers\Admin\AboutUsPageController;
use Illuminate\Support\Facades\Route;

Route::get('about-us', [AboutUsPageController::class, 'edit'])->name('about-us.edit');
Route::put('about-us', [AboutUsPageController::class, 'update'])->name('about-us.update');
