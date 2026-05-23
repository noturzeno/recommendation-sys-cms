<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        if (! Auth::check()) {
            // Redirect to role-specific login page based on first role
            $firstRole = explode('|', $roles)[0];
            switch ($firstRole) {
                case 'admin':
                case 'super-admin':
                case 'editor-admin':
                case 'staff-admin':
                    return redirect()->route('admin.login');
                case 'vendor':
                    return redirect()->route('vendor.login');
                case 'customer':
                default:
                    return redirect()->route('login');
            }
        }

        $user = Auth::user();

        // Check if account is suspended (for admin roles)
        $adminRoles = ['admin', 'super-admin', 'editor-admin', 'staff-admin'];
        $isAdminRole = false;
        foreach ($adminRoles as $adminRole) {
            if ($user->hasRole($adminRole) || $user->role === $adminRole) {
                $isAdminRole = true;
                break;
            }
        }

        if ($isAdminRole && $user->account_status === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'Your account has been suspended. Please contact the administrator for assistance.');
        }

        // Check if account is active (for admin roles)
        if ($isAdminRole && $user->account_status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'Your account is not active. Please contact the administrator for assistance.');
        }

        // Split roles by pipe (e.g., 'super-admin|editor-admin|staff-admin')
        $allowedRoles = explode('|', $roles);

        // Check if user has any of the allowed Spatie roles
        $hasRole = false;
        foreach ($allowedRoles as $role) {
            // Check Spatie role first
            if ($user->hasRole(trim($role))) {
                $hasRole = true;
                break;
            }
            // Fallback: check legacy role column for backward compatibility
            if ($user->role === trim($role)) {
                $hasRole = true;
                break;
            }
        }

        if (! $hasRole) {
            abort(403, 'User does not have the right roles.');
        }

        return $next($request);
    }
}
