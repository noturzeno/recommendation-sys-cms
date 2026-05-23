<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    /**
     * Admin or storefront customer acting on the activity log row.
     */
    private static function actorKeys(User|Customer $actor): array
    {
        return [
            'user_id' => $actor instanceof User ? $actor->id : null,
            'customer_id' => $actor instanceof Customer ? $actor->id : null,
        ];
    }

    /**
     * Log a user activity
     */
    public function log(
        User|Customer $user,
        string $action,
        string $description,
        ?Model $model = null,
        ?array $properties = null,
        ?Request $request = null
    ): ActivityLog {
        $data = array_merge(self::actorKeys($user), [
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
        ]);

        if ($model) {
            $data['model_type'] = get_class($model);
            $data['model_id'] = $model->id;
        }

        if ($request) {
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();
            $data['url'] = $request->fullUrl();
            $data['method'] = $request->method();
        }

        return ActivityLog::create($data);
    }

    /**
     * Log a model creation
     */
    public function logCreated(User|Customer $user, Model $model, ?Request $request = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = "Created {$modelName}";

        if (method_exists($model, 'getActivityDescription')) {
            $description = $model->getActivityDescription('created');
        }

        return $this->log($user, 'created', $description, $model, null, $request);
    }

    /**
     * Log a model update
     */
    public function logUpdated(User|Customer $user, Model $model, array $changes = [], ?Request $request = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = "Updated {$modelName}";

        if (method_exists($model, 'getActivityDescription')) {
            $description = $model->getActivityDescription('updated');
        }

        return $this->log($user, 'updated', $description, $model, ['changes' => $changes], $request);
    }

    /**
     * Log a model deletion
     */
    public function logDeleted(User|Customer $user, Model $model, ?Request $request = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = "Deleted {$modelName}";

        if (method_exists($model, 'getActivityDescription')) {
            $description = $model->getActivityDescription('deleted');
        }

        return $this->log($user, 'deleted', $description, $model, null, $request);
    }

    /**
     * Log a view action
     */
    public function logViewed(User|Customer $user, Model $model, ?Request $request = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = "Viewed {$modelName}";

        if (method_exists($model, 'getActivityDescription')) {
            $description = $model->getActivityDescription('viewed');
        }

        return $this->log($user, 'viewed', $description, $model, null, $request);
    }

    /**
     * Log a custom action
     */
    public function logAction(
        User|Customer $user,
        string $action,
        string $description,
        ?Model $model = null,
        ?array $properties = null,
        ?Request $request = null
    ): ActivityLog {
        return $this->log($user, $action, $description, $model, $properties, $request);
    }

    /**
     * Get activities for a specific user
     */
    public function getUserActivities(User $user, int $perPage = 15)
    {
        return ActivityLog::forUser($user->id)
            ->with('user')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get activities with filters
     */
    public function getActivities(array $filters = [], int $perPage = 15)
    {
        $query = ActivityLog::with(['user', 'customer']);

        if (isset($filters['user_id'])) {
            $query->forUser($filters['user_id']);
        }

        if (isset($filters['action'])) {
            $query->byAction($filters['action']);
        }

        if (isset($filters['model_type'])) {
            $query->forModel($filters['model_type'], $filters['model_id'] ?? null);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get activity statistics for a user
     */
    public function getUserActivityStatistics(User $user): array
    {
        $totalActivities = ActivityLog::forUser($user->id)->count();
        $todayActivities = ActivityLog::forUser($user->id)
            ->whereDate('created_at', today())
            ->count();
        $thisWeekActivities = ActivityLog::forUser($user->id)
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();
        $thisMonthActivities = ActivityLog::forUser($user->id)
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        // Get activity breakdown by action
        $actionBreakdown = ActivityLog::forUser($user->id)
            ->selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();

        return [
            'total_activities' => $totalActivities,
            'today_activities' => $todayActivities,
            'this_week_activities' => $thisWeekActivities,
            'this_month_activities' => $thisMonthActivities,
            'action_breakdown' => $actionBreakdown,
        ];
    }

    /**
     * Get global activity statistics (all users)
     */
    public function getGlobalActivityStatistics(): array
    {
        $totalActivities = ActivityLog::count();
        $todayActivities = ActivityLog::whereDate('created_at', today())->count();
        $thisWeekActivities = ActivityLog::where('created_at', '>=', now()->startOfWeek())->count();
        $thisMonthActivities = ActivityLog::where('created_at', '>=', now()->startOfMonth())->count();

        // Get activity breakdown by action
        $actionBreakdown = ActivityLog::selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();

        // Get activity breakdown by user
        $userBreakdown = ActivityLog::with('user')
            ->selectRaw('user_id, COUNT(*) as count')
            ->groupBy('user_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return [
            'total_activities' => $totalActivities,
            'today_activities' => $todayActivities,
            'this_week_activities' => $thisWeekActivities,
            'this_month_activities' => $thisMonthActivities,
            'action_breakdown' => $actionBreakdown,
            'user_breakdown' => $userBreakdown,
        ];
    }

    /**
     * Export activities as CSV
     */
    public function exportActivities(array $filters = [])
    {
        $activities = $this->getActivities($filters, 10000); // Get all activities

        $csvData = "ID,User,Action,Description,Model Type,Model ID,IP Address,URL,Method,Created At\n";

        foreach ($activities->items() as $activity) {
            $csvData .= sprintf(
                "%d,%s,%s,\"%s\",%s,%s,%s,%s,%s,%s\n",
                $activity->id,
                $activity->user?->name ?? $activity->customer?->name ?? 'Unknown',
                $activity->action,
                str_replace('"', '""', $activity->description),
                $activity->model_type ?? 'N/A',
                $activity->model_id ?? 'N/A',
                $activity->ip_address ?? 'N/A',
                $activity->url ?? 'N/A',
                $activity->method ?? 'N/A',
                $activity->created_at->format('Y-m-d H:i:s')
            );
        }

        return $csvData;
    }
}
