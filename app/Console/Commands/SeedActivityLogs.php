<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Console\Command;

class SeedActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'activity:seed 
                            {--count=100 : Number of activity logs to create}
                            {--days=30 : Number of days to spread activities across}
                            {--clear : Clear existing activity logs first}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with sample activity logs for testing and demonstration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->option('count');
        $days = (int) $this->option('days');
        $clear = $this->option('clear');

        if ($clear) {
            $this->info('Clearing existing activity logs...');
            ActivityLog::truncate();
        }

        $users = User::all();

        if ($users->isEmpty()) {
            $this->error('No users found. Please create users first.');

            return 1;
        }

        $this->info("Creating {$count} activity logs over the last {$days} days...");

        $startDate = now()->subDays($days);
        $endDate = now();

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            $user = $users->random();
            $createdAt = fake()->dateTimeBetween($startDate, $endDate);

            ActivityLog::factory()
                ->create([
                    'user_id' => $user->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        // Display statistics
        $this->displayStatistics();

        $this->info('Activity logs seeded successfully!');

        return 0;
    }

    /**
     * Display activity statistics
     */
    private function displayStatistics(): void
    {
        $totalActivities = ActivityLog::count();
        $uniqueUsers = ActivityLog::distinct('user_id')->count();
        $actionBreakdown = ActivityLog::selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $this->newLine();
        $this->info('📊 Activity Log Statistics:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Activities', $totalActivities],
                ['Unique Users', $uniqueUsers],
            ]
        );

        $this->info('📈 Top Actions:');
        $this->table(
            ['Action', 'Count'],
            $actionBreakdown->map(fn ($item) => [$item->action, $item->count])->toArray()
        );
    }
}
