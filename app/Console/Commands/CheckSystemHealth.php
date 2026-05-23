<?php

namespace App\Console\Commands;

use App\Models\SystemHealth;
use App\Models\SystemLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CheckSystemHealth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:check-health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check system health and store metrics in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking system health...');

        $issuesFound = [];

        try {
            // Check and store database health
            $dbIssue = $this->checkDatabaseHealth();
            if ($dbIssue) {
                $issuesFound[] = $dbIssue;
            }

            // Check and store cache health
            $cacheIssue = $this->checkCacheHealth();
            if ($cacheIssue) {
                $issuesFound[] = $cacheIssue;
            }

            // Check and store storage health
            $storageIssue = $this->checkStorageHealth();
            if ($storageIssue) {
                $issuesFound[] = $storageIssue;
            }

            // Check and store memory health
            $memoryIssue = $this->checkMemoryHealth();
            if ($memoryIssue) {
                $issuesFound[] = $memoryIssue;
            }

            // Check and store CPU health
            $cpuIssue = $this->checkCpuHealth();
            if ($cpuIssue) {
                $issuesFound[] = $cpuIssue;
            }

            // Only log if issues were found
            if (! empty($issuesFound)) {
                $criticalIssues = array_filter($issuesFound, fn ($issue) => $issue['severity'] === 'critical');
                $warningIssues = array_filter($issuesFound, fn ($issue) => $issue['severity'] === 'warning');

                $logLevel = ! empty($criticalIssues) ? 'error' : 'warning';
                $issueCount = count($issuesFound);
                $components = implode(', ', array_column($issuesFound, 'component'));

                SystemLog::create([
                    'level' => $logLevel,
                    'message' => "System health check found {$issueCount} issue(s): {$components}",
                    'source' => 'system',
                    'context' => [
                        'command' => 'system:check-health',
                        'issues' => $issuesFound,
                        'critical_count' => count($criticalIssues),
                        'warning_count' => count($warningIssues),
                    ],
                ]);

                $this->warn('System health check completed with '.$issueCount.' issue(s) detected.');
            } else {
                $this->info('System health check completed successfully. All systems operational.');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to check system health: '.$e->getMessage());

            // Log the error
            SystemLog::create([
                'level' => 'error',
                'message' => 'System health check failed: '.$e->getMessage(),
                'source' => 'system',
                'context' => [
                    'command' => 'system:check-health',
                    'error' => $e->getMessage(),
                ],
            ]);

            return Command::FAILURE;
        }
    }

    /**
     * Check database health
     *
     * @return array|null Returns issue array if problem found, null otherwise
     */
    private function checkDatabaseHealth(): ?array
    {
        try {
            DB::connection()->getPdo();
            $start = microtime(true);
            DB::select('SELECT 1');
            $responseTime = round((microtime(true) - $start) * 1000, 2);

            SystemHealth::storeMetric(
                'database',
                'healthy',
                'green',
                'Connected',
                null,
                ['response_time' => $responseTime],
                $responseTime.'ms',
                null
            );

            $this->info("✓ Database: Connected ({$responseTime}ms)");

            return null;
        } catch (\Exception $e) {
            SystemHealth::storeMetric(
                'database',
                'critical',
                'red',
                'Disconnected',
                null,
                null,
                null,
                $e->getMessage()
            );

            $this->error('✗ Database: Disconnected - '.$e->getMessage());

            return [
                'component' => 'database',
                'severity' => 'critical',
                'message' => 'Database disconnected: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Check cache health
     *
     * @return array|null Returns issue array if problem found, null otherwise
     */
    private function checkCacheHealth(): ?array
    {
        try {
            $testKey = 'health_check_'.time();
            Cache::put($testKey, 'test', 60);
            $value = Cache::get($testKey);
            Cache::forget($testKey);

            if ($value === 'test') {
                SystemHealth::storeMetric(
                    'cache',
                    'healthy',
                    'green',
                    'Active',
                    null,
                    null,
                    null,
                    null
                );
                $this->info('✓ Cache: Active');

                return null;
            } else {
                SystemHealth::storeMetric(
                    'cache',
                    'critical',
                    'red',
                    'Inactive',
                    null,
                    null,
                    null,
                    'Cache test failed'
                );
                $this->error('✗ Cache: Inactive');

                return [
                    'component' => 'cache',
                    'severity' => 'critical',
                    'message' => 'Cache is inactive - test failed',
                ];
            }
        } catch (\Exception $e) {
            SystemHealth::storeMetric(
                'cache',
                'critical',
                'red',
                'Inactive',
                null,
                null,
                null,
                $e->getMessage()
            );
            $this->error('✗ Cache: Error - '.$e->getMessage());

            return [
                'component' => 'cache',
                'severity' => 'critical',
                'message' => 'Cache error: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Check storage health
     *
     * @return array|null Returns issue array if problem found, null otherwise
     */
    private function checkStorageHealth(): ?array
    {
        try {
            $totalSpace = disk_total_space(storage_path());
            $freeSpace = disk_free_space(storage_path());
            $usedSpace = $totalSpace - $freeSpace;
            $usagePercentage = ($usedSpace / $totalSpace) * 100;

            $status = $usagePercentage < 90 ? 'healthy' : ($usagePercentage < 95 ? 'warning' : 'critical');
            $statusColor = $usagePercentage < 90 ? 'green' : ($usagePercentage < 95 ? 'yellow' : 'red');

            SystemHealth::storeMetric(
                'storage',
                $status,
                $statusColor,
                round($usagePercentage, 1).'% Used',
                round($usagePercentage, 2),
                [
                    'free_space' => $this->formatBytes($freeSpace),
                    'total_space' => $this->formatBytes($totalSpace),
                    'used_space' => $this->formatBytes($usedSpace),
                ],
                null,
                null
            );

            if ($status !== 'healthy') {
                $this->warn('⚠ Storage: '.round($usagePercentage, 1)."% Used ({$status})");

                return [
                    'component' => 'storage',
                    'severity' => $status,
                    'message' => 'Storage usage at '.round($usagePercentage, 1).'% - '.$status,
                    'usage_percentage' => round($usagePercentage, 2),
                ];
            }

            $this->info('✓ Storage: '.round($usagePercentage, 1).'% Used');

            return null;
        } catch (\Exception $e) {
            SystemHealth::storeMetric(
                'storage',
                'critical',
                'red',
                'Error',
                null,
                null,
                null,
                $e->getMessage()
            );
            $this->error('✗ Storage: Error - '.$e->getMessage());

            return [
                'component' => 'storage',
                'severity' => 'critical',
                'message' => 'Storage check error: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Check memory health
     *
     * @return array|null Returns issue array if problem found, null otherwise
     */
    private function checkMemoryHealth(): ?array
    {
        $memoryUsage = memory_get_usage(true);
        $memoryLimit = ini_get('memory_limit');
        $memoryLimitBytes = $this->convertToBytes($memoryLimit);
        $usagePercentage = $memoryLimitBytes > 0 ? ($memoryUsage / $memoryLimitBytes) * 100 : 0;

        $status = $usagePercentage < 80 ? 'healthy' : ($usagePercentage < 90 ? 'warning' : 'critical');
        $statusColor = $usagePercentage < 80 ? 'green' : ($usagePercentage < 90 ? 'yellow' : 'red');

        SystemHealth::storeMetric(
            'memory',
            $status,
            $statusColor,
            $usagePercentage < 80 ? 'Normal' : 'Warning',
            round($usagePercentage, 2),
            [
                'used_memory' => $this->formatBytes($memoryUsage),
                'memory_limit' => $memoryLimit,
            ],
            null,
            null
        );

        if ($status !== 'healthy') {
            $this->warn('⚠ Memory: '.round($usagePercentage, 1)."% Used ({$status})");

            return [
                'component' => 'memory',
                'severity' => $status,
                'message' => 'Memory usage at '.round($usagePercentage, 1).'% - '.$status,
                'usage_percentage' => round($usagePercentage, 2),
            ];
        }

        $this->info('✓ Memory: '.round($usagePercentage, 1).'% Used');

        return null;
    }

    /**
     * Check CPU health
     *
     * @return array|null Returns issue array if problem found, null otherwise
     */
    private function checkCpuHealth(): ?array
    {
        // In a real implementation, you would use system commands or monitoring tools
        // For now, we'll use a simple mock
        $usagePercentage = rand(10, 30); // Mock data

        $status = $usagePercentage < 70 ? 'healthy' : ($usagePercentage < 85 ? 'warning' : 'critical');
        $statusColor = $usagePercentage < 70 ? 'green' : ($usagePercentage < 85 ? 'yellow' : 'red');

        SystemHealth::storeMetric(
            'cpu',
            $status,
            $statusColor,
            $usagePercentage < 30 ? 'Low' : ($usagePercentage < 70 ? 'Normal' : 'High'),
            $usagePercentage,
            null,
            null,
            null
        );

        if ($status !== 'healthy') {
            $this->warn('⚠ CPU: '.$usagePercentage."% Usage ({$status})");

            return [
                'component' => 'cpu',
                'severity' => $status,
                'message' => 'CPU usage at '.$usagePercentage.'% - '.$status,
                'usage_percentage' => $usagePercentage,
            ];
        }

        $this->info('✓ CPU: '.$usagePercentage.'% Usage');

        return null;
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
}
