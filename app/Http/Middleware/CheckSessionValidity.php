<?php

namespace App\Http\Middleware;

use App\Models\UserLoginSession;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionValidity
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Admin/staff sessions only (default `web` guard). Customer storefront uses `customer` guard.
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $currentSessionId = session()->getId();

            // Check if current session is marked as inactive in database
            $sessionRecord = UserLoginSession::where('user_id', $user->id)
                ->where('session_id', $currentSessionId)
                ->where('is_active', false)
                ->first();

            // If session is marked as inactive, logout the user
            if ($sessionRecord) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Redirect to login page
                return redirect()->route('admin.login')->with('message', 'Your session has been terminated by an administrator.');
            }
        }

        return $next($request);
    }
}
