<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\System\AdminInvitationRequest;
use App\Http\Requests\Admin\System\AdminUpdateRequest;
use App\Http\Requests\Admin\System\SystemSettingsRequest;
use App\Mail\AdminInvitation;
use App\Models\SystemHealth;
use App\Models\SystemLog;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserLoginSession;
use App\Services\LoginSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class SystemController extends Controller
{
    protected LoginSessionService $loginSessionService;

    public function __construct(LoginSessionService $loginSessionService)
    {
        $this->loginSessionService = $loginSessionService;
    }

    /**
     * Display the system administration dashboard
     * Shows system overview, admin users, health status, and settings
     */
    public function index(Request $request)
    {
        // Get admin statistics
        $adminStats = $this->getAdminStatistics();

        // Get admin users with pagination
        $adminUsersQuery = $this->getAdminUsers($request);
        $adminUsers = $adminUsersQuery->paginate(15)->withQueryString();

        // Handle AJAX requests for pagination
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.system.partials.admin-users-list', compact('adminUsers'))->render(),
                'pagination' => [
                    'current_page' => $adminUsers->currentPage(),
                    'last_page' => $adminUsers->lastPage(),
                    'per_page' => $adminUsers->perPage(),
                    'total' => $adminUsers->total(),
                ],
            ])->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0')
                ->header('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        }

        // Get system logs
        $systemLogs = $this->getSystemLogs();

        // Get role statistics
        $roleStats = $this->getRoleStatistics();

        // Get system settings
        $systemSettings = $this->getSettingsArray();

        // Get system health status
        $systemHealth = $this->getSystemHealthStatus();

        // Calculate overall system health percentage
        $systemHealthSummary = $this->calculateSystemHealthPercentage();

        // Get admin roles (super-admin, editor-admin, staff-admin) from database
        $adminRoles = Role::whereIn('name', ['super-admin', 'editor-admin', 'staff-admin'])
            ->orderBy('name')
            ->get();

        $response = response()->view('admin.system.admin', compact(
            'adminStats',
            'adminUsers',
            'systemLogs',
            'roleStats',
            'systemSettings',
            'systemHealth',
            'systemHealthSummary',
            'adminRoles'
        ));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('system_index_'.time()));

        return $response;
    }

    /**
     * Get comprehensive admin statistics
     */
    private function getAdminStatistics(): array
    {
        return [
            'total_admins' => User::where('role', 'admin')->count(),
            'active_admins' => User::where('role', 'admin')->where('account_status', 'active')->count(),
            'active_sessions' => UserLoginSession::where('is_active', true)->count(),
            'recent_logins' => UserLoginSession::where('login_at', '>=', now()->subHours(24))->count(),
            'uptime' => $this->getSystemUptime(),
        ];
    }

    /**
     * Get admin users with their details
     * Supports pagination and search
     */
    private function getAdminUsers($request = null)
    {
        $query = User::where('role', 'admin')
            ->select(['id', 'name', 'email', 'phone', 'account_status', 'role', 'created_at'])
            ->with('roles');

        // Apply search if provided
        if ($request && $request->has('search') && ! empty($request->get('search'))) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply status filter if provided
        if ($request && $request->has('status') && $request->get('status') !== 'all') {
            $query->where('account_status', $request->get('status'));
        }

        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Get admin user by ID
     */
    public function getAdminUser($id)
    {
        try {
            $admin = User::where('role', 'admin')
                ->where('id', $id)
                ->with('roles')
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'phone' => $admin->phone,
                    'account_status' => $admin->account_status,
                    'role' => $admin->role,
                    'roles' => $admin->roles->pluck('name')->toArray(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Admin user not found',
            ], 404);
        }
    }

    /**
     * Get recent system logs
     */
    private function getSystemLogs()
    {
        return SystemLog::getRecentForDashboard(10);
    }

    /**
     * Get role statistics
     */
    private function getRoleStatistics(): array
    {
        return [
            'admin_count' => User::where('role', 'admin')->count(),
            'moderator_count' => User::where('role', 'moderator')->count(),
            'support_count' => User::where('role', 'support')->count(),
        ];
    }

    /**
     * Get system uptime percentage
     * Optimized to prevent memory exhaustion by using efficient database queries
     */
    private function getSystemUptime(): string
    {
        try {
            // Get the oldest system log or health check entry to determine system start time
            $oldestLog = SystemLog::orderBy('created_at', 'asc')->first();
            $oldestHealth = SystemHealth::orderBy('created_at', 'asc')->first();

            // Determine start time from oldest available record
            $startTime = null;

            if ($oldestLog && $oldestHealth) {
                // Use the earliest of the two
                $startTime = $oldestLog->created_at < $oldestHealth->created_at
                    ? $oldestLog->created_at
                    : $oldestHealth->created_at;
            } elseif ($oldestLog) {
                $startTime = $oldestLog->created_at;
            } elseif ($oldestHealth) {
                $startTime = $oldestHealth->created_at;
            }

            // If we have a start time, calculate uptime using efficient database aggregation
            if ($startTime) {
                // Use a simpler approach: calculate based on recent health status
                // Check last 7 days with efficient database queries (reduced from 30 days)
                $daysToCheck = 7;
                $cutoffDate = now()->subDays($daysToCheck);

                // Count total health checks and healthy checks using efficient aggregation
                // This avoids loading all records into memory
                $components = ['database', 'cache', 'storage', 'memory', 'cpu'];

                // Get count of healthy checks for each component in the period
                $totalHealthyChecks = 0;
                $totalChecks = 0;

                foreach ($components as $component) {
                    $componentTotal = SystemHealth::where('created_at', '>=', $cutoffDate)
                        ->where('component', $component)
                        ->count();

                    $componentHealthy = SystemHealth::where('created_at', '>=', $cutoffDate)
                        ->where('component', $component)
                        ->where('status', 'healthy')
                        ->count();

                    $totalChecks += $componentTotal;
                    $totalHealthyChecks += $componentHealthy;
                }

                // Calculate uptime percentage based on component health
                if ($totalChecks > 0) {
                    // Average health across all components
                    $uptimePercentage = ($totalHealthyChecks / $totalChecks) * 100;
                } else {
                    // Fallback: calculate based on time elapsed since start
                    $elapsedTime = now()->diffInMinutes($startTime);
                    $totalTime = $daysToCheck * 24 * 60; // days in minutes
                    $uptimePercentage = min(100, ($elapsedTime / $totalTime) * 100);
                }

                return number_format(min(100, max(0, $uptimePercentage)), 1).'%';
            }

            // Fallback: no historical data, assume high uptime
            return '99.9%';
        } catch (\Exception $e) {
            // Fallback to calculated uptime based on available data
            Log::warning('Failed to calculate system uptime: '.$e->getMessage());

            return '99.9%';
        }
    }

    /**
     * Calculate overall system health percentage
     */
    private function calculateSystemHealthPercentage(): array
    {
        $latestHealth = SystemHealth::getLatestHealthStatus();

        if (empty($latestHealth)) {
            return [
                'percentage' => 0,
                'status' => 'unknown',
                'message' => 'No health data available',
            ];
        }

        $components = ['database', 'cache', 'storage', 'memory', 'cpu'];
        $totalComponents = count($components);
        $healthyComponents = 0;
        $hasCritical = false;
        $hasWarning = false;

        foreach ($components as $component) {
            $health = $latestHealth[$component] ?? null;

            if ($health) {
                if ($health['status'] === 'healthy') {
                    $healthyComponents++;
                } elseif ($health['status'] === 'critical') {
                    $hasCritical = true;
                } elseif ($health['status'] === 'warning') {
                    $hasWarning = true;
                }
            }
        }

        // Calculate percentage: each healthy component contributes 20%
        // But penalize for critical issues
        $basePercentage = ($healthyComponents / $totalComponents) * 100;

        // Apply penalties
        if ($hasCritical) {
            $basePercentage = min($basePercentage, 50); // Max 50% if critical issues
        } elseif ($hasWarning) {
            $basePercentage = min($basePercentage, 85); // Max 85% if warnings
        }

        // Determine status
        if ($basePercentage >= 90) {
            $status = 'healthy';
            $message = 'All systems operational';
        } elseif ($basePercentage >= 70) {
            $status = 'warning';
            $message = 'Some systems need attention';
        } else {
            $status = 'critical';
            $message = 'System issues detected';
        }

        return [
            'percentage' => round($basePercentage),
            'status' => $status,
            'message' => $message,
        ];
    }

    /**
     * Get system health status for view
     * Returns latest health status from database or checks if needed
     */
    private function getSystemHealthStatus(): array
    {
        // Get latest health status from database
        $latestHealth = SystemHealth::getLatestHealthStatus();

        // Check if we need to perform a new health check (if last check is older than 5 minutes)
        $needsCheck = false;
        foreach (['database', 'cache', 'storage', 'memory', 'cpu'] as $component) {
            if (! isset($latestHealth[$component])) {
                $needsCheck = true;
                break;
            }

            $checkedAt = $latestHealth[$component]['checked_at'] ?? null;
            if ($checkedAt && now()->diffInMinutes($checkedAt) > 5) {
                $needsCheck = true;
                break;
            }
        }

        // Perform health check if needed
        if ($needsCheck || empty($latestHealth)) {
            $this->checkAndStoreSystemHealth();
            $latestHealth = SystemHealth::getLatestHealthStatus();
        }

        // Format for view
        $formattedHealth = [];
        foreach (['database', 'cache', 'storage', 'memory', 'cpu'] as $component) {
            $health = $latestHealth[$component] ?? null;

            if ($health) {
                $formattedHealth[$component] = [
                    'status_color' => $health['status_color'],
                    'status_text' => $health['status_text'] ?? $this->formatHealthStatus($component, $health),
                    'usage_percentage' => $health['usage_percentage'],
                ];
            } else {
                // Default values if no health data available
                $formattedHealth[$component] = [
                    'status_color' => 'gray',
                    'status_text' => 'Unknown',
                    'usage_percentage' => null,
                ];
            }
        }

        return $formattedHealth;
    }

    /**
     * Format health status text for display
     */
    private function formatHealthStatus(string $component, array $health): string
    {
        switch ($component) {
            case 'database':
                return $health['status'] === 'connected' ? 'Connected' : 'Disconnected';
            case 'cache':
                return $health['status'] === 'active' ? 'Active' : 'Inactive';
            case 'storage':
                return isset($health['usage_percentage'])
                    ? round($health['usage_percentage'], 1).'% Used'
                    : 'Unknown';
            case 'memory':
                return $health['status'] === 'normal' ? 'Normal' : 'Warning';
            case 'cpu':
                return isset($health['usage_percentage'])
                    ? ($health['usage_percentage'] < 30 ? 'Low' : ($health['usage_percentage'] < 70 ? 'Normal' : 'High'))
                    : 'Unknown';
            default:
                return 'Unknown';
        }
    }

    /**
     * Check and store system health metrics
     */
    private function checkAndStoreSystemHealth(): void
    {
        // Check and store database health
        $dbHealth = $this->checkDatabaseHealth();
        SystemHealth::storeMetric(
            'database',
            $dbHealth['status'] === 'connected' ? 'healthy' : 'critical',
            $dbHealth['status_color'],
            $dbHealth['status'] === 'connected' ? 'Connected' : 'Disconnected',
            null,
            $dbHealth,
            isset($dbHealth['response_time']) ? $dbHealth['response_time'].'ms' : null,
            $dbHealth['error'] ?? null
        );

        // Check and store cache health
        $cacheHealth = $this->checkCacheHealth();
        SystemHealth::storeMetric(
            'cache',
            $cacheHealth['status'] === 'active' ? 'healthy' : 'critical',
            $cacheHealth['status_color'],
            $cacheHealth['status'] === 'active' ? 'Active' : 'Inactive',
            null,
            $cacheHealth,
            null,
            $cacheHealth['error'] ?? null
        );

        // Check and store storage health
        $storageHealth = $this->checkStorageHealth();
        SystemHealth::storeMetric(
            'storage',
            $storageHealth['status'] === 'normal' ? 'healthy' : ($storageHealth['status'] === 'warning' ? 'warning' : 'critical'),
            $storageHealth['status_color'],
            isset($storageHealth['usage_percentage']) ? round($storageHealth['usage_percentage'], 1).'% Used' : 'Unknown',
            $storageHealth['usage_percentage'] ?? null,
            $storageHealth,
            null,
            $storageHealth['error'] ?? null
        );

        // Check and store memory health
        $memoryHealth = $this->checkMemoryHealth();
        SystemHealth::storeMetric(
            'memory',
            $memoryHealth['status'] === 'normal' ? 'healthy' : 'warning',
            $memoryHealth['status_color'],
            $memoryHealth['status'] === 'normal' ? 'Normal' : 'Warning',
            $memoryHealth['usage_percentage'] ?? null,
            $memoryHealth,
            null,
            null
        );

        // Check and store CPU health
        $cpuHealth = $this->checkCpuHealth();
        SystemHealth::storeMetric(
            'cpu',
            $cpuHealth['status'] === 'normal' ? 'healthy' : 'warning',
            $cpuHealth['status_color'],
            isset($cpuHealth['usage_percentage'])
                ? ($cpuHealth['usage_percentage'] < 30 ? 'Low' : ($cpuHealth['usage_percentage'] < 70 ? 'Normal' : 'High'))
                : 'Unknown',
            $cpuHealth['usage_percentage'] ?? null,
            $cpuHealth,
            null,
            null
        );
    }

    /**
     * Get system health status (API endpoint)
     */
    public function getSystemHealth()
    {
        try {
            // Perform fresh health check
            $this->checkAndStoreSystemHealth();

            $health = [
                'database' => $this->checkDatabaseHealth(),
                'cache' => $this->checkCacheHealth(),
                'storage' => $this->checkStorageHealth(),
                'memory' => $this->checkMemoryHealth(),
                'cpu' => $this->checkCpuHealth(),
            ];

            return response()->json([
                'success' => true,
                'health' => $health,
                'overall_status' => $this->getOverallHealthStatus($health),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get system health: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check database health
     */
    private function checkDatabaseHealth(): array
    {
        try {
            DB::connection()->getPdo();

            return [
                'status' => 'connected',
                'response_time' => $this->getDatabaseResponseTime(),
                'status_color' => 'green',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'disconnected',
                'error' => $e->getMessage(),
                'status_color' => 'red',
            ];
        }
    }

    /**
     * Check cache health
     */
    private function checkCacheHealth(): array
    {
        try {
            $testKey = 'health_check_'.time();
            Cache::put($testKey, 'test', 60);
            $value = Cache::get($testKey);
            Cache::forget($testKey);

            return [
                'status' => $value === 'test' ? 'active' : 'inactive',
                'status_color' => $value === 'test' ? 'green' : 'red',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'inactive',
                'error' => $e->getMessage(),
                'status_color' => 'red',
            ];
        }
    }

    /**
     * Check storage health
     */
    private function checkStorageHealth(): array
    {
        try {
            $totalSpace = disk_total_space(storage_path());
            $freeSpace = disk_free_space(storage_path());
            $usedSpace = $totalSpace - $freeSpace;
            $usagePercentage = ($usedSpace / $totalSpace) * 100;

            return [
                'status' => $usagePercentage < 90 ? 'normal' : 'warning',
                'usage_percentage' => round($usagePercentage, 2),
                'free_space' => $this->formatBytes($freeSpace),
                'total_space' => $this->formatBytes($totalSpace),
                'status_color' => $usagePercentage < 90 ? 'green' : 'yellow',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'status_color' => 'red',
            ];
        }
    }

    /**
     * Check memory health
     */
    private function checkMemoryHealth(): array
    {
        $memoryUsage = memory_get_usage(true);
        $memoryLimit = ini_get('memory_limit');
        $memoryLimitBytes = $this->convertToBytes($memoryLimit);
        $usagePercentage = ($memoryUsage / $memoryLimitBytes) * 100;

        return [
            'status' => $usagePercentage < 80 ? 'normal' : 'warning',
            'usage_percentage' => round($usagePercentage, 2),
            'used_memory' => $this->formatBytes($memoryUsage),
            'memory_limit' => $memoryLimit,
            'status_color' => $usagePercentage < 80 ? 'green' : 'yellow',
        ];
    }

    /**
     * Check CPU health (mock implementation)
     */
    private function checkCpuHealth(): array
    {
        // In a real implementation, you would use system commands or monitoring tools
        return [
            'status' => 'normal',
            'usage_percentage' => rand(10, 30), // Mock data
            'status_color' => 'green',
        ];
    }

    /**
     * Get overall system health status
     */
    private function getOverallHealthStatus(array $health): string
    {
        $hasErrors = collect($health)->contains(function ($component) {
            return $component['status_color'] === 'red';
        });

        $hasWarnings = collect($health)->contains(function ($component) {
            return $component['status_color'] === 'yellow';
        });

        if ($hasErrors) {
            return 'critical';
        } elseif ($hasWarnings) {
            return 'warning';
        } else {
            return 'healthy';
        }
    }

    /**
     * Get database response time
     */
    private function getDatabaseResponseTime(): float
    {
        $start = microtime(true);
        DB::select('SELECT 1');

        return round((microtime(true) - $start) * 1000, 2);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }

    /**
     * Convert memory limit string to bytes
     */
    private function convertToBytes(string $memoryLimit): int
    {
        $memoryLimit = trim($memoryLimit);
        $last = strtolower($memoryLimit[strlen($memoryLimit) - 1]);
        $memoryLimit = (int) $memoryLimit;

        switch ($last) {
            case 'g':
                $memoryLimit *= 1024;
            case 'm':
                $memoryLimit *= 1024;
            case 'k':
                $memoryLimit *= 1024;
        }

        return $memoryLimit;
    }

    /**
     * Update system settings
     */
    public function updateSettings(SystemSettingsRequest $request)
    {
        try {
            $validated = $request->validated();

            // Define settings with their types and descriptions
            $settingsConfig = [
                'maintenance_mode' => [
                    'type' => 'boolean',
                    'description' => 'Enable maintenance mode for system updates',
                ],
                'email_notifications' => [
                    'type' => 'boolean',
                    'description' => 'Send system alerts via email',
                ],
                'auto_backup' => [
                    'type' => 'boolean',
                    'description' => 'Automatically backup system data',
                ],
                'security_logging' => [
                    'type' => 'boolean',
                    'description' => 'Log all security events',
                ],
                'customer_login_email_enabled' => [
                    'type' => 'boolean',
                    'description' => 'Allow storefront customers to sign in with email and password',
                ],
                'customer_login_google_enabled' => [
                    'type' => 'boolean',
                    'description' => 'Allow Google sign-in for customers (when implemented)',
                ],
                'customer_login_facebook_enabled' => [
                    'type' => 'boolean',
                    'description' => 'Allow Facebook sign-in for customers (when implemented)',
                ],
                'customer_login_phone_enabled' => [
                    'type' => 'boolean',
                    'description' => 'Allow phone/OTP sign-in for customers (when implemented)',
                ],
            ];

            // Update settings in database
            foreach ($validated as $key => $value) {
                $config = $settingsConfig[$key] ?? ['type' => 'boolean', 'description' => null];
                SystemSetting::set(
                    $key,
                    $value,
                    $config['type'],
                    $config['description']
                );
            }

            // Clear cache
            SystemSetting::clearCache();

            Log::info('System settings updated', $validated);

            return response()->json([
                'success' => true,
                'message' => 'System settings updated successfully',
                'settings' => $validated,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update system settings: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get system settings (API endpoint)
     */
    public function getSettings()
    {
        try {
            $settings = $this->getSettingsArray();

            return response()->json([
                'success' => true,
                'settings' => $settings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get settings: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get system settings as array
     */
    private function getSettingsArray(): array
    {
        return [
            'maintenance_mode' => SystemSetting::get('maintenance_mode', false),
            'email_notifications' => SystemSetting::get('email_notifications', true),
            'auto_backup' => SystemSetting::get('auto_backup', true),
            'security_logging' => SystemSetting::get('security_logging', true),
            'customer_login_email_enabled' => SystemSetting::get('customer_login_email_enabled', true),
            'customer_login_google_enabled' => SystemSetting::get('customer_login_google_enabled', false),
            'customer_login_facebook_enabled' => SystemSetting::get('customer_login_facebook_enabled', false),
            'customer_login_phone_enabled' => SystemSetting::get('customer_login_phone_enabled', false),
        ];
    }

    /**
     * Display system information page
     * Shows configuration data from .env file with masked sensitive keys
     */
    public function information()
    {
        try {
            $configData = $this->getSystemInformation();

            return view('admin.system.information', compact('configData'));
        } catch (\Exception $e) {
            Log::error('Failed to load system information: '.$e->getMessage());

            return view('admin.system.information', [
                'configData' => [],
                'error' => 'Failed to load system information',
            ]);
        }
    }

    /**
     * Get system information from configuration
     * Shows only essential configuration values like API keys
     */
    private function getSystemInformation(): array
    {
        $config = [];

        // Essential Application Configuration
        $config['Application'] = [
            'APP_NAME' => $this->formatConfigValue(config('app.name')),
            'APP_ENV' => $this->formatConfigValue(config('app.env')),
            'APP_DEBUG' => config('app.debug') ? 'true' : 'false',
            'APP_URL' => $this->formatConfigValue(config('app.url')),
            'APP_KEY' => $this->maskKey(config('app.key')),
        ];

        // Database Configuration (Essential for troubleshooting)
        $config['Database'] = [
            'DB_CONNECTION' => $this->formatConfigValue(config('database.default')),
            'DB_HOST' => $this->formatConfigValue(config('database.connections.'.config('database.default').'.host')),
            'DB_DATABASE' => $this->formatConfigValue(config('database.connections.'.config('database.default').'.database')),
            'DB_USERNAME' => $this->formatConfigValue(config('database.connections.'.config('database.default').'.username')),
            'DB_PASSWORD' => $this->maskPassword(config('database.connections.'.config('database.default').'.password')),
        ];

        // API Keys and External Services
        $apiKeys = [];

        // Check for common API keys in environment
        $apiKeyNames = [
            'STRIPE_KEY', 'STRIPE_SECRET', 'PAYPAL_CLIENT_ID', 'PAYPAL_CLIENT_SECRET',
            'GOOGLE_API_KEY', 'GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET',
            'FACEBOOK_APP_ID', 'FACEBOOK_APP_SECRET', 'TWITTER_CLIENT_ID', 'TWITTER_CLIENT_SECRET',
            'AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY', 'AWS_DEFAULT_REGION',
            'SLACK_WEBHOOK_URL', 'SLACK_BOT_TOKEN', 'SLACK_DEFAULT_CHANNEL', 'DISCORD_WEBHOOK_URL',
            'SENDGRID_API_KEY', 'MAILGUN_SECRET', 'TWILIO_SID', 'TWILIO_TOKEN',
            'PUSHER_APP_KEY', 'PUSHER_APP_SECRET', 'PUSHER_APP_CLUSTER',
            'JWT_SECRET', 'PASSPORT_CLIENT_ID', 'PASSPORT_CLIENT_SECRET',
            'RECAPTCHA_SITE_KEY', 'RECAPTCHA_SECRET_KEY',
            'OPENAI_API_KEY', 'ANTHROPIC_API_KEY',
            'GITHUB_TOKEN', 'BITBUCKET_CLIENT_ID', 'BITBUCKET_CLIENT_SECRET',
            'DIGITALOCEAN_TOKEN', 'CLOUDFLARE_API_TOKEN',
            'MIXPANEL_TOKEN', 'AMPLITUDE_API_KEY', 'SEGMENT_WRITE_KEY',
        ];

        foreach ($apiKeyNames as $key) {
            $value = env($key);
            if (! empty($value)) {
                // Don't mask channel names and other non-sensitive values
                if (in_array($key, ['SLACK_DEFAULT_CHANNEL'])) {
                    $apiKeys[$key] = $this->formatConfigValue($value);
                } else {
                    $apiKeys[$key] = $this->maskKey($value);
                }
            }
        }

        // Add custom API keys from config files
        $customApiKeys = [
            'SLACK_BOT_TOKEN' => $this->maskKey(config('slack.bot_token')),
            'SLACK_DEFAULT_CHANNEL' => $this->formatConfigValue(config('slack.default_channel')),
            'SLACK_WEBHOOK_URL' => $this->maskKey(config('slack.webhook_url')),
            'SLACK_BOT_USER_OAUTH_TOKEN' => $this->maskKey(config('slack.bot_user_oauth_token')),
        ];

        foreach ($customApiKeys as $key => $value) {
            if (! empty($value)) {
                if (is_array($value)) {
                    $apiKeys[$key] = implode(', ', $value);
                } else {
                    $apiKeys[$key] = $this->formatConfigValue($value);
                }
            }
        }

        if (! empty($apiKeys)) {
            $config['API Keys & Services'] = $apiKeys;
        }

        // Mail Configuration (Essential for notifications)
        $mailConfig = [];
        $mailHost = config('mail.mailers.smtp.host');
        $mailUsername = config('mail.mailers.smtp.username');
        $mailPassword = config('mail.mailers.smtp.password');

        if (! empty($mailHost) || ! empty($mailUsername) || ! empty($mailPassword)) {
            $mailConfig = [
                'MAIL_MAILER' => $this->formatConfigValue(config('mail.default')),
                'MAIL_HOST' => $this->formatConfigValue($mailHost),
                'MAIL_USERNAME' => $this->formatConfigValue($mailUsername),
                'MAIL_PASSWORD' => $this->maskPassword($mailPassword),
                'MAIL_FROM_ADDRESS' => $this->formatConfigValue(config('mail.from.address')),
                'MAIL_FROM_NAME' => $this->formatConfigValue(config('mail.from.name')),
            ];
        }

        if (! empty($mailConfig)) {
            $config['Mail Configuration'] = $mailConfig;
        }

        // System Information (Essential for troubleshooting)
        $config['System'] = [
            'PHP_VERSION' => PHP_VERSION,
            'LARAVEL_VERSION' => app()->version(),
            'SERVER_SOFTWARE' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'MEMORY_LIMIT' => ini_get('memory_limit'),
            'UPLOAD_MAX_FILESIZE' => ini_get('upload_max_filesize'),
        ];

        return $config;
    }

    /**
     * Format configuration value for display
     * Handles arrays, null values, and other data types
     */
    private function formatConfigValue($value): string
    {
        if (is_null($value)) {
            return 'Not set';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_array($value)) {
            return implode(', ', $value);
        }

        if (is_object($value)) {
            return get_class($value);
        }

        return (string) $value;
    }

    /**
     * Mask sensitive keys (like APP_KEY)
     */
    private function maskKey(?string $key): string
    {
        if (empty($key)) {
            return 'Not set';
        }

        if (strlen($key) <= 8) {
            return str_repeat('*', strlen($key));
        }

        // Show first 4 characters and last 3 characters with a standard number of asterisks
        $start = substr($key, 0, 4);
        $end = substr($key, -3);

        // Use a standard masking pattern instead of exact count
        $maskLength = min(12, max(8, strlen($key) - 7)); // Between 8-12 asterisks

        return $start.str_repeat('*', $maskLength).$end;
    }

    /**
     * Mask passwords and sensitive values
     */
    private function maskPassword(?string $password): string
    {
        if (empty($password)) {
            return 'Not set';
        }

        return str_repeat('*', min(strlen($password), 8));
    }

    /**
     * Export system data
     */
    public function exportSystemData()
    {
        try {
            $data = [
                'exported_at' => now()->toISOString(),
                'admin_stats' => $this->getAdminStatistics(),
                'role_stats' => $this->getRoleStatistics(),
                'system_health' => $this->getSystemHealth()->getData(),
                'admin_users' => $this->getAdminUsers(),
            ];

            $filename = 'system_export_'.now()->format('Y-m-d_H-i-s').'.json';

            return response()->json($data)
                ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
                ->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export system data: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create admin user and send invitation email
     */
    public function createAdmin(AdminInvitationRequest $request)
    {
        try {
            $validated = $request->validated();

            // Generate a temporary password (will be changed when user sets up password)
            $tempPassword = Str::random(32);

            // Create admin user with temporary password
            $admin = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($tempPassword),
                'role' => 'admin',
                'account_status' => $validated['account_status'],
                'phone' => $validated['phone'] ?? null,
                'email_verified_at' => null, // Will be verified when password is set
            ]);

            // Assign Spatie role (super-admin, editor-admin, or staff-admin)
            $spatieRole = $validated['role'] ?? 'staff-admin'; // Default to staff-admin if not specified
            $admin->assignRole($spatieRole);

            // Generate invitation token (store in password_reset_tokens table)
            $invitationToken = Str::random(64);

            // Store token in password_reset_tokens table (using Laravel's built-in mechanism)
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $admin->email],
                [
                    'token' => Hash::make($invitationToken),
                    'created_at' => now(),
                ]
            );

            // Send invitation email
            $emailSent = false;
            $emailError = null;

            try {
                Mail::to($admin->email)->send(new AdminInvitation(
                    $admin->name,
                    $admin->email,
                    $invitationToken
                ));

                $emailSent = true;
                Log::info('Admin invitation sent', [
                    'admin_id' => $admin->id,
                    'email' => $admin->email,
                    'sent_by' => auth()->id(),
                ]);
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
                Log::error('Failed to send admin invitation email', [
                    'admin_id' => $admin->id,
                    'email' => $admin->email,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            // Return response with email status
            if ($emailSent) {
                return response()->json([
                    'success' => true,
                    'message' => 'Admin user created and invitation email sent successfully!',
                    'admin' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                    ],
                ]);
            } else {
                // Admin created but email failed
                return response()->json([
                    'success' => true,
                    'message' => 'Admin user created successfully, but invitation email could not be sent.',
                    'warning' => 'Email Error: '.($emailError ?? 'Unknown error. Please check your mail configuration in .env file.'),
                    'admin' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                    ],
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to create admin user: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create admin user: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get admin users with filtering (for API endpoint)
     */
    public function getAdminUsersList()
    {
        try {
            $filter = request()->get('filter', 'all'); // all, active, inactive

            $query = User::where('role', 'admin')
                ->select(['id', 'name', 'email', 'account_status', 'created_at']);

            if ($filter === 'active') {
                $query->where('account_status', 'active');
            } elseif ($filter === 'inactive') {
                $query->where('account_status', '!=', 'active');
            }

            $adminUsers = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'users' => $adminUsers,
                'filter' => $filter,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get admin users: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update admin user
     */
    public function updateAdmin($id, AdminUpdateRequest $request)
    {
        try {
            $admin = User::where('role', 'admin')
                ->where('id', $id)
                ->firstOrFail();

            $validated = $request->validated();

            // Update admin user
            $admin->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'account_status' => $validated['account_status'],
            ]);

            // Update roles if using Spatie Permission
            if ($admin->roles && method_exists($admin, 'syncRoles')) {
                $admin->syncRoles([$validated['role']]);
            }

            Log::info('Admin user updated', [
                'admin_id' => $admin->id,
                'updated_by' => auth()->id(),
                'changes' => $validated,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Admin user updated successfully!',
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'phone' => $admin->phone,
                    'account_status' => $admin->account_status,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update admin user: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update admin user: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show admin password setup form
     * This is for newly created admin users to set their initial password
     */
    public function showSetupPasswordForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        // Validate token and email are present
        if (! $token || ! $email) {
            return redirect()->route('admin.login')->with('error', 'Invalid setup link. Please contact your administrator.');
        }

        // Check if token exists and is valid
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $passwordReset || ! Hash::check($token, $passwordReset->token)) {
            return redirect()->route('admin.login')->with('error', 'Invalid or expired setup link. Please contact your administrator.');
        }

        // Check if token is expired (24 hours)
        $tokenAge = now()->diffInHours($passwordReset->created_at);
        if ($tokenAge > 24) {
            return redirect()->route('admin.login')->with('error', 'This setup link has expired. Please contact your administrator.');
        }

        // Check if user exists and is an admin
        $user = User::where('email', $email)
            ->where('role', 'admin')
            ->first();

        if (! $user) {
            return redirect()->route('admin.login')->with('error', 'User not found.');
        }

        return view('auth.admin-setup-password', [
            'token' => $token,
            'email' => $email,
            'user' => $user,
        ]);
    }

    /**
     * Process admin password setup
     */
    public function setupPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $token = $request->input('token');
        $email = $request->input('email');
        $password = $request->input('password');

        // Check if token exists and is valid
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $passwordReset || ! Hash::check($token, $passwordReset->token)) {
            return back()->withInput()->withErrors([
                'token' => 'Invalid or expired setup link. Please contact your administrator.',
            ]);
        }

        // Check if token is expired (24 hours)
        $tokenAge = now()->diffInHours($passwordReset->created_at);
        if ($tokenAge > 24) {
            return back()->withInput()->withErrors([
                'token' => 'This setup link has expired. Please contact your administrator.',
            ]);
        }

        // Find the admin user
        $user = User::where('email', $email)
            ->where('role', 'admin')
            ->first();

        if (! $user) {
            return back()->withInput()->withErrors([
                'email' => 'User not found.',
            ]);
        }

        try {
            // Update password
            $user->password = Hash::make($password);

            // Mark email as verified
            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
            }

            // Ensure account is active
            if ($user->account_status !== 'active') {
                $user->account_status = 'active';
            }

            // Ensure Spatie role is assigned (in case it wasn't assigned during invitation)
            // Check if user has any Spatie admin role
            $hasAdminRole = $user->hasRole('super-admin') ||
                           $user->hasRole('editor-admin') ||
                           $user->hasRole('staff-admin');

            if (! $hasAdminRole) {
                // Assign default staff-admin role if no role is assigned
                $user->assignRole('staff-admin');
                Log::info('Assigned default staff-admin role during password setup', [
                    'admin_id' => $user->id,
                    'email' => $user->email,
                ]);
            }

            $user->save();

            // Delete the password reset token
            DB::table('password_reset_tokens')
                ->where('email', $email)
                ->delete();

            Log::info('Admin password setup completed', [
                'admin_id' => $user->id,
                'email' => $user->email,
            ]);

            // Redirect to login with success message
            return redirect()->route('admin.login')->with('success', 'Password set successfully! You can now login with your new password.');
        } catch (\Exception $e) {
            Log::error('Failed to setup admin password: '.$e->getMessage(), [
                'admin_id' => $user->id ?? null,
                'email' => $email,
            ]);

            return back()->withInput()->withErrors([
                'password' => 'Failed to set password. Please try again or contact your administrator.',
            ]);
        }
    }
}
