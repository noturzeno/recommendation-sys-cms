<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserLoginSession;
use App\Services\LoginSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSessionsController extends Controller
{
    protected LoginSessionService $loginSessionService;

    public function __construct(LoginSessionService $loginSessionService)
    {
        $this->loginSessionService = $loginSessionService;
    }

    /**
     * Display login sessions overview in admin dashboard
     */
    public function index()
    {
        $stats = $this->loginSessionService->getSessionStatistics();
        $recentSessions = $this->loginSessionService->getRecentSessions(10);

        $response = response()->view('admin.system.session', compact('stats', 'recentSessions'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('admin_sessions_'.time()));

        return $response;
    }

    /**
     * Get all login sessions with filters
     */
    public function getSessions(Request $request): JsonResponse
    {
        $query = UserLoginSession::with('user');

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('role')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('login_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('login_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $sessions = $query->latest('login_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $sessions,
        ]);
    }

    /**
     * Get session statistics for dashboard
     */
    public function getStatistics(): JsonResponse
    {
        $stats = $this->loginSessionService->getSessionStatistics();

        // Additional statistics
        $deviceStats = UserLoginSession::selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->get();

        $browserStats = UserLoginSession::selectRaw('browser, COUNT(*) as count')
            ->groupBy('browser')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        $osStats = UserLoginSession::selectRaw('operating_system, COUNT(*) as count')
            ->groupBy('operating_system')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'session_stats' => $stats,
                'device_stats' => $deviceStats,
                'browser_stats' => $browserStats,
                'os_stats' => $osStats,
            ],
        ]);
    }

    /**
     * Get sessions for a specific user
     */
    public function getUserSessions(Request $request, int $userId): JsonResponse
    {
        $user = User::findOrFail($userId);
        $sessions = $this->loginSessionService->getSessionsByUser($userId, 50);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'sessions' => $sessions,
            ],
        ]);
    }

    /**
     * Get session details
     */
    public function show(int $sessionId): JsonResponse
    {
        $session = UserLoginSession::with('user')->findOrFail($sessionId);

        return response()->json([
            'success' => true,
            'data' => $session,
        ]);
    }

    /**
     * Force logout a user session (admin only)
     */
    public function forceLogout(int $sessionId): JsonResponse
    {
        $session = UserLoginSession::findOrFail($sessionId);

        if ($session->is_active) {
            // Mark session as inactive in database
            $this->loginSessionService->markSessionInactive($session);

            // If this is the current user's session, also logout from Laravel session
            if ($session->session_id === session()->getId()) {
                auth()->guard('web')->logout();
                session()->invalidate();
                session()->regenerateToken();
            }

            return response()->json([
                'success' => true,
                'message' => 'Session terminated successfully',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Session is already inactive',
        ], 400);
    }

    /**
     * Get active sessions count
     */
    public function getActiveSessionsCount(): JsonResponse
    {
        $activeCount = UserLoginSession::active()->count();

        return response()->json([
            'success' => true,
            'data' => [
                'active_sessions' => $activeCount,
            ],
        ]);
    }

    /**
     * Export sessions data
     */
    public function export(Request $request)
    {
        $query = UserLoginSession::with('user');

        // Apply same filters as getSessions
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('role')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('login_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('login_at', '<=', $request->date_to);
        }

        $sessions = $query->latest('login_at')->get();

        // Generate CSV content
        $csvData = "ID,User Name,User Email,Role,IP Address,Device,Browser,OS,Country,City,Login Time,Logout Time,Duration (minutes),Active\n";

        foreach ($sessions as $session) {
            $csvData .= sprintf(
                "%d,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $session->id,
                $session->user->name,
                $session->user->email,
                $session->user->role,
                $session->ip_address,
                $session->device_type,
                $session->browser,
                $session->operating_system,
                $session->country,
                $session->city,
                $session->login_at->format('Y-m-d H:i:s'),
                $session->logout_at ? $session->logout_at->format('Y-m-d H:i:s') : 'N/A',
                $session->duration ?? 'N/A',
                $session->is_active ? 'Yes' : 'No'
            );
        }

        $filename = 'login_sessions_'.now()->format('Y-m-d_H-i-s').'.csv';

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
