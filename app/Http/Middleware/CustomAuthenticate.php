<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            // Determine redirect based on the route prefix
            if ($request->is('admin/*')) {
                return redirect()->route('admin.login');
            } elseif ($request->is('vendor/*')) {
                return redirect()->route('vendor.login');
            } else {
                return redirect()->route('login');
            }
        }

        return $next($request);
    }
}
