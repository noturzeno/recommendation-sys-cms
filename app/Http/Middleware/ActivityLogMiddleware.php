<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogMiddleware
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log activities for authenticated users
        if (Auth::check()) {
            $user = Auth::user();

            // Log login activity
            if ($request->routeIs('login') && $response->getStatusCode() === 302) {
                $this->activityLogService->logAction(
                    $user,
                    'logged_in',
                    'Logged into the system',
                    null,
                    null,
                    $request
                );
            }

            // Log logout activity
            if ($request->routeIs('logout')) {
                $this->activityLogService->logAction(
                    $user,
                    'logged_out',
                    'Logged out of the system',
                    null,
                    null,
                    $request
                );
            }
        }

        return $response;
    }
}
