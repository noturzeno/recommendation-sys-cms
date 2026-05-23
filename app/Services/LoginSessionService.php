<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Models\UserLoginSession;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginSessionService
{
    /**
     * Create a new login session record for an admin (User) or storefront customer.
     */
    public function createLoginSession(Authenticatable $user, Request $request): UserLoginSession
    {
        $userAgent = $request->userAgent() ?? 'Unknown';
        $ipAddress = $request->ip();

        $deviceInfo = $this->parseUserAgent($userAgent);
        $locationInfo = $this->getLocationInfo($ipAddress);

        $payload = [
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'device_type' => $deviceInfo['device_type'],
            'browser' => $deviceInfo['browser'],
            'operating_system' => $deviceInfo['os'],
            'country' => $locationInfo['country'],
            'city' => $locationInfo['city'],
            'login_at' => now(),
            'last_activity_at' => now(),
            'is_active' => true,
            'session_id' => Session::getId(),
            'additional_data' => [
                'login_method' => 'web',
                'remember_me' => $request->boolean('remember'),
                'referer' => $request->header('referer'),
            ],
        ];

        if ($user instanceof Customer) {
            $payload['customer_id'] = $user->id;
            $payload['user_id'] = null;
        } elseif ($user instanceof User) {
            $payload['user_id'] = $user->id;
            $payload['customer_id'] = null;
        } else {
            throw new \InvalidArgumentException('Unsupported authenticatable type for login session.');
        }

        return UserLoginSession::create($payload);
    }

    public function updateLastActivity(UserLoginSession $session): void
    {
        $session->updateLastActivity();
    }

    public function markSessionInactive(UserLoginSession $session): void
    {
        $session->markAsInactive();
    }

    /**
     * Get active session scoped to actor type.
     */
    public function getActiveSession(Authenticatable $user): ?UserLoginSession
    {
        $query = UserLoginSession::query()
            ->where('session_id', Session::getId())
            ->where('is_active', true);

        if ($user instanceof Customer) {
            $query->where('customer_id', $user->id);
        } elseif ($user instanceof User) {
            $query->where('user_id', $user->id);
        }

        return $query->latest('login_at')->first();
    }

    /**
     * Resolve the session row to close on logout when the current PHP session id does not
     * match the login request (e.g. API logout using only a Sanctum Bearer token).
     */
    public function getActiveSessionOrLatest(Authenticatable $user): ?UserLoginSession
    {
        $current = $this->getActiveSession($user);
        if ($current) {
            return $current;
        }

        $query = UserLoginSession::query()->where('is_active', true);

        if ($user instanceof Customer) {
            $query->where('customer_id', $user->id);
        } elseif ($user instanceof User) {
            $query->where('user_id', $user->id);
        } else {
            return null;
        }

        return $query->latest('login_at')->first();
    }

    private function parseUserAgent(string $userAgent): array
    {
        $deviceType = 'desktop';
        $browser = 'Unknown';
        $os = 'Unknown';

        if (preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent)) {
            $deviceType = 'mobile';
        } elseif (preg_match('/iPad|Tablet/i', $userAgent)) {
            $deviceType = 'tablet';
        }

        if (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/Opera/i', $userAgent)) {
            $browser = 'Opera';
        }

        if (preg_match('/Windows NT 10/i', $userAgent)) {
            $os = 'Windows 10';
        } elseif (preg_match('/Windows NT 6.1/i', $userAgent)) {
            $os = 'Windows 7';
        } elseif (preg_match('/Windows NT 6.0/i', $userAgent)) {
            $os = 'Windows Vista';
        } elseif (preg_match('/Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) {
            $os = 'iOS';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ];
    }

    private function getLocationInfo(?string $ipAddress): array
    {
        if (! $ipAddress) {
            return [
                'country' => 'Unknown',
                'city' => 'Unknown',
            ];
        }

        if ($ipAddress === '127.0.0.1' || $ipAddress === '::1' || str_starts_with($ipAddress, '192.168.') || str_starts_with($ipAddress, '10.')) {
            return [
                'country' => 'Local',
                'city' => 'Local',
            ];
        }

        return [
            'country' => 'Unknown',
            'city' => 'Unknown',
        ];
    }

    public function getSessionStatistics(): array
    {
        $totalSessions = UserLoginSession::count();
        $activeSessions = UserLoginSession::active()->count();
        $todaySessions = UserLoginSession::whereDate('login_at', today())->count();
        $thisWeekSessions = UserLoginSession::where('login_at', '>=', now()->startOfWeek())->count();
        $thisMonthSessions = UserLoginSession::where('login_at', '>=', now()->startOfMonth())->count();

        return [
            'total_sessions' => $totalSessions,
            'active_sessions' => $activeSessions,
            'today_sessions' => $todaySessions,
            'this_week_sessions' => $thisWeekSessions,
            'this_month_sessions' => $thisMonthSessions,
        ];
    }

    public function getRecentSessions(int $limit = 10): Collection
    {
        return UserLoginSession::with(['user', 'customer'])
            ->latest('login_at')
            ->limit($limit)
            ->get();
    }

    /**
     * @deprecated Use getSessionsForUserId for admin numeric id.
     */
    public function getSessionsByUser(int $userId, int $limit = 20): Collection
    {
        return UserLoginSession::where('user_id', $userId)
            ->latest('login_at')
            ->limit($limit)
            ->get();
    }

    public function getSessionsForStaffUser(User $user, int $limit = 10): Collection
    {
        return UserLoginSession::where('user_id', $user->id)
            ->latest('login_at')
            ->limit($limit)
            ->get();
    }

    public function getUserRecentSessions(User $user, int $limit = 10): Collection
    {
        return $this->getSessionsForStaffUser($user, $limit);
    }

    public function getUserSessionStatistics(User $user): array
    {
        $totalSessions = UserLoginSession::where('user_id', $user->id)->count();
        $activeSessions = UserLoginSession::where('user_id', $user->id)->where('is_active', true)->count();
        $todaySessions = UserLoginSession::where('user_id', $user->id)
            ->whereDate('login_at', today())
            ->count();
        $thisWeekSessions = UserLoginSession::where('user_id', $user->id)
            ->where('login_at', '>=', now()->startOfWeek())
            ->count();
        $thisMonthSessions = UserLoginSession::where('user_id', $user->id)
            ->where('login_at', '>=', now()->startOfMonth())
            ->count();

        return [
            'total_sessions' => $totalSessions,
            'active_sessions' => $activeSessions,
            'today_sessions' => $todaySessions,
            'this_week_sessions' => $thisWeekSessions,
            'this_month_sessions' => $thisMonthSessions,
        ];
    }

    public function getUserSessions(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return UserLoginSession::where('user_id', $user->id)
            ->latest('login_at')
            ->paginate($perPage);
    }

    public function getCurrentSessionId(): string
    {
        return Session::getId();
    }
}
