<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemActivityLogController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display the system activity log page
     */
    public function index()
    {
        $activityStats = $this->activityLogService->getGlobalActivityStatistics();

        // Log activity
        $this->activityLogService->logAction(
            Auth::user(),
            'viewed',
            'Viewed system activity log',
            null,
            null,
            request()
        );

        $response = response()->view('admin.system.activity-log', compact('activityStats'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('system_activity_log_'.time()));

        return $response;
    }

    /**
     * Get system activity log data
     */
    public function getActivityLog(Request $request)
    {
        $perPage = $request->get('per_page', 15);

        // Check if users list is requested
        if ($request->has('users')) {
            $users = \App\Models\User::select('id', 'name', 'email')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'users' => $users,
            ]);
        }

        // Check if export is requested
        if ($request->has('export')) {
            return $this->exportActivityLog($request);
        }

        $filters = [
            'user_id' => $request->get('user_id'),
            'action' => $request->get('action'),
            'model_type' => $request->get('model_type'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Remove empty filters
        $filters = array_filter($filters, function ($value) {
            return $value !== null && $value !== '';
        });

        $activities = $this->activityLogService->getActivities($filters, $perPage);

        return response()->json([
            'success' => true,
            'activities' => $activities,
        ]);
    }

    /**
     * Export activity log as CSV
     */
    private function exportActivityLog(Request $request)
    {
        $filters = [
            'user_id' => $request->get('user_id'),
            'action' => $request->get('action'),
            'model_type' => $request->get('model_type'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Remove empty filters
        $filters = array_filter($filters, function ($value) {
            return $value !== null && $value !== '';
        });

        $csvData = $this->activityLogService->exportActivities($filters);
        $filename = 'system_activity_log_'.now()->format('Y-m-d_H-i-s').'.csv';

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
