<?php

namespace App\Providers;

use App\Repositories\Admin\BlogCategoryRepository;
use App\Repositories\Admin\BlogPostRepository;
use App\Repositories\Admin\ContactUsSubmissionRepository;
use App\Repositories\Admin\Contracts\UserRepositoryInterface;
use App\Repositories\Admin\CustomerRepository;
use App\Repositories\Admin\PopupRepository;
use App\Repositories\Admin\UserRepository;
use App\Repositories\Admin\VendorRepository;
use App\Services\Admin\AdminService;
use App\Services\Admin\BlogService;
use App\Services\Admin\ContactUsSubmissionService;
use App\Services\Admin\ContentService;
use App\Services\Admin\CustomerService;
use App\Services\Admin\InteractionService;
use App\Services\Admin\UserService;
use App\Services\Admin\VendorService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repository Interfaces
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);

        // Register Repositories as Singletons
        $this->app->singleton(UserRepository::class);
        $this->app->singleton(BlogCategoryRepository::class);
        $this->app->singleton(BlogPostRepository::class);
        $this->app->singleton(PopupRepository::class);
        $this->app->singleton(ContactUsSubmissionRepository::class);
        $this->app->singleton(VendorRepository::class);
        $this->app->singleton(CustomerRepository::class);

        // Register Services as Singletons
        $this->app->singleton(UserService::class);
        $this->app->singleton(BlogService::class);
        $this->app->singleton(ContentService::class);
        $this->app->singleton(InteractionService::class);
        $this->app->singleton(AdminService::class);
        $this->app->singleton(VendorService::class);
        $this->app->singleton(CustomerService::class);
        $this->app->singleton(ContactUsSubmissionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'development' || config('app.env') === 'staging' || config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
