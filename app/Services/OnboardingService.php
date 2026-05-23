<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OnboardingService
{
    protected $user;

    protected $cachePrefix = 'onboarding_';

    public function __construct($user = null)
    {
        $this->user = $user ?? auth()->user();
    }

    /**
     * Get user's onboarding progress
     */
    public function getProgress(string $flow = 'default'): array
    {
        $cacheKey = $this->cachePrefix.$this->user->id.'_'.$flow;

        return Cache::remember($cacheKey, 3600, function () use ($flow) {
            $progress = DB::table('user_onboarding_progress')
                ->where('customer_id', $this->user->id)
                ->where('flow_name', $flow)
                ->first();

            return $progress ? json_decode($progress->progress_data, true) : [];
        });
    }

    /**
     * Mark a step as completed
     */
    public function completeStep(string $stepId, string $flow = 'default'): bool
    {
        $progress = $this->getProgress($flow);
        $progress['completed_steps'][] = $stepId;
        $progress['last_completed_at'] = now()->toISOString();

        $this->saveProgress($progress, $flow);
        $this->clearCache($flow);

        return true;
    }

    /**
     * Check if a step is completed
     */
    public function isStepCompleted(string $stepId, string $flow = 'default'): bool
    {
        $progress = $this->getProgress($flow);

        return in_array($stepId, $progress['completed_steps'] ?? []);
    }

    /**
     * Check if user has completed the entire flow
     */
    public function isFlowCompleted(string $flow = 'default'): bool
    {
        $progress = $this->getProgress($flow);

        // Check if flow is explicitly marked as completed
        if ($progress['completed'] ?? false) {
            return true;
        }

        // Fallback to checking if all steps are completed
        $flowConfig = $this->getFlowConfig($flow);
        $completedSteps = $progress['completed_steps'] ?? [];
        $totalSteps = count($flowConfig['steps'] ?? []);

        return count($completedSteps) >= $totalSteps;
    }

    /**
     * Get the next step for the user
     */
    public function getNextStep(string $flow = 'default'): ?array
    {
        $flowConfig = $this->getFlowConfig($flow);
        $progress = $this->getProgress($flow);
        $completedSteps = $progress['completed_steps'] ?? [];

        foreach ($flowConfig['steps'] as $step) {
            if (! in_array($step['id'], $completedSteps)) {
                return $step;
            }
        }

        return null;
    }

    /**
     * Start a new onboarding flow
     */
    public function startFlow(string $flow = 'default'): bool
    {
        $progress = [
            'started_at' => now()->toISOString(),
            'completed_steps' => [],
            'last_completed_at' => null,
            'flow_version' => $this->getFlowConfig($flow)['version'] ?? '1.0',
        ];

        $this->saveProgress($progress, $flow);
        $this->clearCache($flow);

        return true;
    }

    /**
     * Reset user's onboarding progress
     */
    public function resetFlow(string $flow = 'default'): bool
    {
        DB::table('user_onboarding_progress')
            ->where('customer_id', $this->user->id)
            ->where('flow_name', $flow)
            ->delete();

        $this->clearCache($flow);

        return true;
    }

    /**
     * Get flow configuration
     */
    public function getFlowConfig(string $flow = 'default'): array
    {
        $flows = [
            'default' => [
                'version' => '1.0',
                'name' => 'Default Onboarding',
                'steps' => [
                    [
                        'id' => 'welcome',
                        'title' => 'Welcome to Keystone!',
                        'description' => 'Let\'s take a quick tour to help you get started.',
                        'type' => 'modal',
                        'target' => null,
                        'position' => 'center',
                    ],
                    [
                        'id' => 'dashboard_overview',
                        'title' => 'Dashboard Overview',
                        'description' => 'This is your main dashboard where you can see all important information.',
                        'type' => 'tooltip',
                        'target' => '.dashboard-header',
                        'position' => 'bottom',
                    ],
                    [
                        'id' => 'navigation_menu',
                        'title' => 'Navigation Menu',
                        'description' => 'Use this menu to navigate between different sections of the platform.',
                        'type' => 'tooltip',
                        'target' => '.sidebar-nav',
                        'position' => 'right',
                    ],
                    [
                        'id' => 'user_profile',
                        'title' => 'User Profile',
                        'description' => 'Click here to access your profile settings and account information.',
                        'type' => 'tooltip',
                        'target' => '.user-menu',
                        'position' => 'bottom-left',
                    ],
                ],
            ],
            'admin' => [
                'version' => '1.0',
                'name' => 'Admin Onboarding',
                'steps' => [
                    [
                        'id' => 'admin_welcome',
                        'title' => 'Admin Dashboard',
                        'description' => 'Welcome to the admin panel. Let\'s explore the key features.',
                        'type' => 'modal',
                        'target' => null,
                        'position' => 'center',
                    ],
                    [
                        'id' => 'course_management',
                        'title' => 'Course Management',
                        'description' => 'Manage all courses from this section. Create, edit, and organize your course offerings.',
                        'type' => 'tooltip',
                        'target' => '[data-onboarding="course-management"]',
                        'position' => 'right',
                    ],
                    [
                        'id' => 'user_management',
                        'title' => 'User Management',
                        'description' => 'View and manage all users including customers, vendors, and admins.',
                        'type' => 'tooltip',
                        'target' => '[data-onboarding="user-management"]',
                        'position' => 'right',
                    ],
                    [
                        'id' => 'analytics_dashboard',
                        'title' => 'Analytics Dashboard',
                        'description' => 'Track performance metrics and user engagement with detailed analytics.',
                        'type' => 'tooltip',
                        'target' => '[data-onboarding="analytics"]',
                        'position' => 'right',
                    ],
                ],
            ],
            'vendor' => [
                'version' => '1.0',
                'name' => 'Vendor Onboarding',
                'steps' => [
                    [
                        'id' => 'vendor_welcome',
                        'title' => 'Welcome, Vendor!',
                        'description' => 'Let\'s help you set up your vendor account and start listing courses.',
                        'type' => 'modal',
                        'target' => null,
                        'position' => 'center',
                    ],
                    [
                        'id' => 'create_first_course',
                        'title' => 'Create Your First Course',
                        'description' => 'Click here to create and publish your first course listing.',
                        'type' => 'tooltip',
                        'target' => '[data-onboarding="create-course"]',
                        'position' => 'bottom',
                    ],
                    [
                        'id' => 'manage_bookings',
                        'title' => 'Manage Bookings',
                        'description' => 'View and manage all course bookings and student enrollments.',
                        'type' => 'tooltip',
                        'target' => '[data-onboarding="manage-bookings"]',
                        'position' => 'right',
                    ],
                ],
            ],
        ];

        return $flows[$flow] ?? $flows['default'];
    }

    /**
     * Save progress to database
     */
    protected function saveProgress(array $progress, string $flow): void
    {
        DB::table('user_onboarding_progress')->updateOrInsert(
            [
                'customer_id' => $this->user->id,
                'flow_name' => $flow,
            ],
            [
                'progress_data' => json_encode($progress),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Clear cache for user's progress
     */
    protected function clearCache(string $flow): void
    {
        $cacheKey = $this->cachePrefix.$this->user->id.'_'.$flow;
        Cache::forget($cacheKey);
    }

    /**
     * Get all available flows
     */
    public function getAvailableFlows(): array
    {
        $flows = [
            'default' => [
                'version' => '1.0',
                'name' => 'Default Onboarding',
                'steps' => [],
            ],
            'admin' => [
                'version' => '1.0',
                'name' => 'Admin Onboarding',
                'steps' => [],
            ],
        ];

        return array_keys($flows);
    }

    /**
     * Check if user should see onboarding
     */
    public function shouldShowOnboarding(string $flow = 'default'): bool
    {
        // Don't show if already completed
        if ($this->isFlowCompleted($flow)) {
            return false;
        }

        // Check if user has dismissed onboarding
        $progress = $this->getProgress($flow);

        return ! ($progress['dismissed'] ?? false);
    }

    /**
     * Check if user has any onboarding progress (any flow)
     */
    public function hasAnyOnboardingProgress(): bool
    {
        return DB::table('user_onboarding_progress')
            ->where('customer_id', $this->user->id)
            ->exists();
    }

    /**
     * Check if user has completed or dismissed any onboarding
     */
    public function hasCompletedOrDismissedAnyOnboarding(): bool
    {
        $progress = DB::table('user_onboarding_progress')
            ->where('customer_id', $this->user->id)
            ->get();

        \Log::info('User has completed or dismissed any onboarding', [
            'customer_id' => $this->user->id,
            'progress' => $progress,
        ]);

        foreach ($progress as $record) {
            $data = json_decode($record->progress_data, true);
            if (($data['completed'] ?? false) || ($data['dismissed'] ?? false)) {
                return true;
            }
        }

        \Log::info('User has not completed or dismissed any onboarding', [
            'customer_id' => $this->user->id,
            'progress' => $progress,
        ]);

        return false;
    }

    /**
     * Get the actual flow name from database for a user
     */
    public function getActualFlowName(): ?string
    {
        $record = DB::table('user_onboarding_progress')
            ->where('customer_id', $this->user->id)
            ->first();

        return $record ? $record->flow_name : null;
    }

    /**
     * Complete entire flow
     */
    public function completeFlow(string $flow = 'default'): bool
    {
        $progress = $this->getProgress($flow);
        $progress['completed'] = true;
        $progress['completed_at'] = now()->toISOString();

        $this->saveProgress($progress, $flow);
        $this->clearCache($flow);

        return true;
    }

    /**
     * Dismiss onboarding for user
     */
    public function dismissFlow(string $flow = 'default'): bool
    {
        $progress = $this->getProgress($flow);
        $progress['dismissed'] = true;
        $progress['dismissed_at'] = now()->toISOString();

        $this->saveProgress($progress, $flow);
        $this->clearCache($flow);

        return true;
    }
}
