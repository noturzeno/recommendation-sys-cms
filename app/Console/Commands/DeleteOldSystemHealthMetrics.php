<?php

namespace App\Console\Commands;

use App\Models\SystemHealth;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteOldSystemHealthMetrics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:delete-old-health-metrics {--days=7 : Number of days to keep (default: 7)} {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete system health metrics older than specified days (default: 7 days)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');

        if ($days < 1) {
            $this->error('Days must be a positive integer.');

            return Command::FAILURE;
        }

        $this->info("Deleting system health metrics older than {$days} days...");

        try {
            // Calculate the cutoff date
            $cutoffDate = Carbon::now()->subDays($days);

            // Count records to be deleted
            $countToDelete = SystemHealth::where('created_at', '<', $cutoffDate)->count();

            if ($countToDelete === 0) {
                $this->info('No records found to delete.');

                return Command::SUCCESS;
            }

            // Ask for confirmation in non-production or if not forced
            if (! $this->option('force')) {
                if (! $this->confirm("Are you sure you want to delete {$countToDelete} record(s) older than {$days} days?")) {
                    $this->info('Operation cancelled.');

                    return Command::SUCCESS;
                }
            }

            // Delete the records
            $deletedCount = SystemHealth::where('created_at', '<', $cutoffDate)->delete();

            $this->info("Successfully deleted {$deletedCount} record(s) from system_health_metrics.");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to delete old system health metrics: '.$e->getMessage());

            return Command::FAILURE;
        }
    }
}
