<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\BlogPost;
use App\Models\Popup;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing activity logs
        ActivityLog::truncate();

        // Get users for activity logging
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');

            return;
        }

        $this->command->info('Creating sample activity logs...');

        // Create activities for the last 30 days
        $startDate = now()->subDays(30);
        $endDate = now();

        // Sample activity data
        $activities = [
            // Login/Logout activities
            ['action' => 'logged_in', 'description' => 'Logged into the system'],
            ['action' => 'logged_out', 'description' => 'Logged out of the system'],

            // Profile activities
            ['action' => 'profile_updated', 'description' => 'Updated profile information'],
            ['action' => 'password_changed', 'description' => 'Changed account password'],
            ['action' => 'file_uploaded', 'description' => 'Uploaded profile image'],
            ['action' => 'file_deleted', 'description' => 'Deleted profile image'],

            // Review activities
            ['action' => 'created', 'description' => 'Created new review', 'model_type' => Review::class],
            ['action' => 'updated', 'description' => 'Updated review', 'model_type' => Review::class],
            ['action' => 'deleted', 'description' => 'Deleted review', 'model_type' => Review::class],

            // Blog activities
            ['action' => 'created', 'description' => 'Created new blog post', 'model_type' => BlogPost::class],
            ['action' => 'updated', 'description' => 'Updated blog post', 'model_type' => BlogPost::class],
            ['action' => 'published', 'description' => 'Published blog post', 'model_type' => BlogPost::class],
            ['action' => 'viewed', 'description' => 'Viewed blog post', 'model_type' => BlogPost::class],

            // Popup activities
            ['action' => 'created', 'description' => 'Created new popup', 'model_type' => Popup::class],
            ['action' => 'updated', 'description' => 'Updated popup settings', 'model_type' => Popup::class],
            ['action' => 'activated', 'description' => 'Activated popup', 'model_type' => Popup::class],
            ['action' => 'deactivated', 'description' => 'Deactivated popup', 'model_type' => Popup::class],

            // System activities
            ['action' => 'exported', 'description' => 'Exported data to CSV'],
            ['action' => 'imported', 'description' => 'Imported data from CSV'],
            ['action' => 'viewed', 'description' => 'Viewed dashboard'],
            ['action' => 'viewed', 'description' => 'Viewed analytics'],
            ['action' => 'viewed', 'description' => 'Viewed user management'],
            ['action' => 'viewed', 'description' => 'Viewed activity log'],
        ];

        // Sample IP addresses and user agents
        $ipAddresses = [
            '192.168.1.100', '192.168.1.101', '192.168.1.102',
            '10.0.0.50', '10.0.0.51', '10.0.0.52',
            '203.0.113.1', '203.0.113.2', '203.0.113.3',
            '198.51.100.1', '198.51.100.2', '198.51.100.3',
        ];

        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Edge/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Android 14; Mobile; rv:121.0) Gecko/121.0 Firefox/121.0',
        ];

        $urls = [
            '/admin/dashboard',
            '/admin/reviews',
            '/admin/blog',
            '/admin/blog/create',
            '/admin/blog/1/edit',
            '/admin/popups',
            '/admin/popups/create',
            '/admin/users',
            '/admin/users/1',
            '/admin/account/profile',
            '/admin/account/activity-log',
            '/admin/analytics',
        ];

        $methods = ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'];

        // Create activity logs
        $activityCount = 0;
        $totalActivities = 500; // Number of activities to create

        for ($i = 0; $i < $totalActivities; $i++) {
            $user = $users->random();
            $activity = $activities[array_rand($activities)];
            $createdAt = fake()->dateTimeBetween($startDate, $endDate);

            // Determine model and model_id based on activity
            $modelType = $activity['model_type'] ?? null;
            $modelId = null;

            if ($modelType) {
                $modelClass = $modelType;
                $modelCount = $modelClass::count();
                if ($modelCount > 0) {
                    $modelId = $modelClass::inRandomOrder()->first()->id;
                }
            }

            // Create properties based on action type
            $properties = $this->generateProperties($activity['action'], $modelType);

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => $activity['action'],
                'model_type' => $modelType,
                'model_id' => $modelId,
                'description' => $activity['description'],
                'properties' => $properties,
                'ip_address' => fake()->randomElement($ipAddresses),
                'user_agent' => fake()->randomElement($userAgents),
                'url' => fake()->randomElement($urls),
                'method' => fake()->randomElement($methods),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $activityCount++;
        }

        $this->command->info("Created {$activityCount} activity logs successfully!");

        // Display statistics
        $this->displayStatistics();
    }

    /**
     * Generate properties based on action type
     */
    private function generateProperties(string $action, ?string $modelType): array
    {
        $properties = [];

        switch ($action) {
            case 'created':
            case 'updated':
                $properties = [
                    'changes' => [
                        'field1' => fake()->word(),
                        'field2' => fake()->sentence(),
                        'field3' => fake()->numberBetween(1, 100),
                    ],
                ];
                break;

            case 'file_uploaded':
                $properties = [
                    'file_name' => fake()->word().'.'.fake()->fileExtension(),
                    'file_size' => fake()->numberBetween(1024, 10485760), // 1KB to 10MB
                    'file_type' => fake()->mimeType(),
                ];
                break;

            case 'exported':
                $properties = [
                    'format' => fake()->randomElement(['CSV', 'Excel', 'PDF']),
                    'records_count' => fake()->numberBetween(10, 1000),
                    'export_type' => fake()->randomElement(['users', 'reviews', 'blog']),
                ];
                break;

            case 'imported':
                $properties = [
                    'format' => fake()->randomElement(['CSV', 'Excel']),
                    'records_count' => fake()->numberBetween(10, 500),
                    'import_type' => fake()->randomElement(['users', 'blog']),
                ];
                break;

            case 'password_changed':
                $properties = [
                    'password_strength' => fake()->randomElement(['weak', 'medium', 'strong']),
                    'changed_via' => fake()->randomElement(['profile', 'admin', 'reset']),
                ];
                break;

            case 'logged_in':
                $properties = [
                    'login_method' => fake()->randomElement(['email', 'google', 'facebook']),
                    'remember_me' => fake()->boolean(),
                    'session_duration' => fake()->numberBetween(30, 1440), // 30 minutes to 24 hours
                ];
                break;

            case 'viewed':
                $properties = [
                    'view_duration' => fake()->numberBetween(5, 300), // 5 seconds to 5 minutes
                    'referrer' => fake()->url(),
                    'device_type' => fake()->randomElement(['desktop', 'mobile', 'tablet']),
                ];
                break;
        }

        return $properties;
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
            ->get();

        $this->command->info("\n📊 Activity Log Statistics:");
        $this->command->info("Total Activities: {$totalActivities}");
        $this->command->info("Unique Users: {$uniqueUsers}");

        $this->command->info("\n📈 Action Breakdown:");
        foreach ($actionBreakdown as $action) {
            $this->command->info("  {$action->action}: {$action->count}");
        }
    }
}
