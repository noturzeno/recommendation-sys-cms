<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // Exclude logout route from CSRF verification to prevent 419 errors
        // when session expires. Logout is a safe operation that only clears the session.
        $middleware->validateCsrfTokens(except: [
            'logout',           // Path: /logout
            'auth.logout',      // Route name
        ]);

        // Replace Spatie middleware with custom role middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'track.activity' => \App\Http\Middleware\TrackUserActivity::class,
            'check.session' => \App\Http\Middleware\CheckSessionValidity::class,
            'custom.auth' => \App\Http\Middleware\CustomAuthenticate::class,
            'activity.log' => \App\Http\Middleware\ActivityLogMiddleware::class,
            'disable.cache' => \App\Http\Middleware\DisableCache::class,
            'setlocale' => \App\Http\Middleware\SetLocale::class,
        ]);

        // Add activity tracking and session validity middleware to web routes
        $middleware->web(append: [
            \App\Http\Middleware\TrackUserActivity::class,
            \App\Http\Middleware\CheckSessionValidity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
