<?php

namespace App\Http\Middleware;

use App\Services\LoginSessionService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    protected LoginSessionService $loginSessionService;

    public function __construct(LoginSessionService $loginSessionService)
    {
        $this->loginSessionService = $loginSessionService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Staff `web` sessions only — avoids treating logged-in storefront customers as admin actors.
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $activeSession = $this->loginSessionService->getActiveSession($user);

            if ($activeSession) {
                $this->loginSessionService->updateLastActivity($activeSession);
            }
        }

        return $response;
    }
}
