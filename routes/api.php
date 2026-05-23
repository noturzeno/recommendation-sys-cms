<?php

use App\Http\Controllers\Api\BlogMetaController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\ClickTrackingController;
use App\Http\Controllers\Api\Customer\CustomerAccountController;
use App\Http\Controllers\Api\Customer\CustomerCouponWalletController;
use App\Http\Controllers\Api\Customer\CustomerFavoritesController;
use App\Http\Controllers\Api\Customer\CustomerPortalProfileController;
use App\Http\Controllers\Api\Customer\CustomerShopReviewController;
use App\Http\Controllers\Api\CustomerLoginOptionsController;
use App\Http\Controllers\Api\FaqPageController;
use App\Http\Controllers\Api\GuidePageController;
use App\Http\Controllers\Api\HomePageController;
use App\Http\Controllers\Api\PromotionLandingPageController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\ShopMetaController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\OnboardingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Authentication API Routes
Route::get('/auth/customer-login-options', CustomerLoginOptionsController::class)->name('api.auth.customer-login-options');
Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
Route::post('/register', [RegisterController::class, 'registerCustomer'])->name('api.auth.register.customer');
Route::post('/vendor-register', [RegisterController::class, 'registerVendor'])->name('api.auth.register.vendor');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('api.password.email');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('api.password.update');

// FAQ page (public read API for storefront /faq)
Route::get('faq', [FaqPageController::class, 'show'])->name('api.faq.show');

// Guide page (public read API for storefront shop listing / guides)
Route::get('guide', [GuidePageController::class, 'show'])->name('api.guide.show');

// Home page (public read API for storefront homepage)
Route::get('home', [HomePageController::class, 'show'])->name('api.home.show');

// Promotion landing pages (public read API)
Route::get('promotion-landings/{slug}', [PromotionLandingPageController::class, 'show'])->name('api.promotion-landings.show');

// Blog (public read API for frontend)
Route::prefix('blog')->name('api.blog.')->group(function () {
    Route::get('meta', [BlogMetaController::class, 'index'])->name('meta');
    Route::get('posts', [BlogPostController::class, 'index'])->name('posts.index');
    Route::get('posts/{slug}', [BlogPostController::class, 'show'])->name('posts.show');
});

// Global header search (public read API)
Route::prefix('search')->name('api.search.')->group(function () {
    Route::get('meta', [SearchController::class, 'meta'])->name('meta');
    Route::get('shops', [SearchController::class, 'shops'])->name('shops');
    Route::get('offers', [SearchController::class, 'offers'])->name('offers');
    Route::get('info', [SearchController::class, 'info'])->name('info');
});

// Shops (public read API for storefront listing)
Route::prefix('shops')->name('api.shops.')->group(function () {
    Route::get('meta', [ShopMetaController::class, 'index'])->name('meta');
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('{slug}/reviews', [ShopController::class, 'reviews'])->name('reviews');
    Route::get('{slug}', [ShopController::class, 'show'])->name('show');
});

// Click Tracking API Routes (Public - no authentication required for tracking)
// Exclude Sanctum stateful middleware to avoid CSRF/session requirement for anonymous tracking
Route::prefix('click-tracking')
    ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
    ->group(function () {
        Route::post('/course', [ClickTrackingController::class, 'recordCourseClick'])->name('api.click-tracking.course');
        Route::post('/timeslot', [ClickTrackingController::class, 'recordTimeslotClick'])->name('api.click-tracking.timeslot');
        Route::post('/vendor', [ClickTrackingController::class, 'recordVendorClick'])->name('api.click-tracking.vendor');
        Route::post('/filter', [ClickTrackingController::class, 'recordFilterClick'])->name('api.click-tracking.filter');
        Route::post('/shop-view', [ClickTrackingController::class, 'recordShopView'])->name('api.click-tracking.shop-view');
        Route::post('/page-view', [ClickTrackingController::class, 'recordPageView'])->name('api.click-tracking.page-view');
    });

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('api.auth.profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('api.auth.profile.update');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('api.auth.password.change');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification link sent!']);
    })->name('api.verification.send');

    // Onboarding API Routes
    Route::prefix('onboarding')->name('api.onboarding.')->group(function () {
        Route::get('/progress/{flow?}', [OnboardingController::class, 'getProgress'])->name('progress');
        Route::get('/all-progress', [OnboardingController::class, 'getAllProgress'])->name('all-progress');
        Route::post('/complete-step', [OnboardingController::class, 'completeStep'])->name('complete-step');
        Route::post('/complete-flow', [OnboardingController::class, 'completeFlow'])->name('complete-flow');
        Route::post('/dismiss-flow', [OnboardingController::class, 'dismissFlow'])->name('dismiss-flow');
        Route::post('/start/{flow}', [OnboardingController::class, 'startFlow'])->name('start');
        Route::get('/flow/{flow}', [OnboardingController::class, 'getFlow'])->name('flow');
        Route::get('/should-show', [OnboardingController::class, 'shouldShow'])->name('should-show');
        Route::post('/reset-flow', [OnboardingController::class, 'resetFlow'])->name('reset-flow');
        Route::post('/reset-all', [OnboardingController::class, 'resetAll'])->name('reset-all');
        Route::get('/users', [OnboardingController::class, 'users'])->name('users');
    });

    // Analytics API Routes (Protected - requires authentication)
    Route::prefix('analytics')->group(function () {
        Route::get('/dashboard', [ClickTrackingController::class, 'getDashboardData'])->name('api.analytics.dashboard');
        Route::get('/popular-courses', [ClickTrackingController::class, 'getPopularCourses'])->name('api.analytics.popular-courses');
        Route::get('/popular-timeslots', [ClickTrackingController::class, 'getPopularTimeslots'])->name('api.analytics.popular-timeslots');
        Route::get('/popular-vendors', [ClickTrackingController::class, 'getPopularVendors'])->name('api.analytics.popular-vendors');
        Route::get('/popular-filters', [ClickTrackingController::class, 'getPopularFilters'])->name('api.analytics.popular-filters');
    });

    // Customer portal (Sanctum bearer; Customer model only — staff users get 403)
    Route::prefix('customer')->name('api.customer.')->group(function () {
        Route::get('/profile', [CustomerPortalProfileController::class, 'show'])->name('profile');
        Route::get('/account', [CustomerAccountController::class, 'show'])->name('account.show');
        Route::get('/coupons', [CustomerCouponWalletController::class, 'index'])->name('coupons.index');
        Route::get('/reviews', [CustomerShopReviewController::class, 'index'])->name('reviews.index');
        Route::get('/favorites', [CustomerFavoritesController::class, 'index'])->name('favorites.index');
    });
});
