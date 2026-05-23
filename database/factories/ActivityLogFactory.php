<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Course;
use App\Models\Order;
use App\Models\Popup;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ActivityLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $actions = [
            'created', 'updated', 'deleted', 'viewed', 'logged_in', 'logged_out',
            'password_changed', 'profile_updated', 'file_uploaded', 'file_deleted',
            'exported', 'imported', 'published', 'cancelled', 'activated', 'deactivated',
        ];

        $action = fake()->randomElement($actions);
        $modelTypes = [
            Course::class, Order::class, Booking::class,
            Review::class, BlogPost::class, Popup::class, User::class,
        ];

        $modelType = fake()->randomElement($modelTypes);
        $modelId = null;

        // Try to get a random model ID if the model type has records
        try {
            $modelClass = $modelType;
            if ($modelClass::count() > 0) {
                $modelId = $modelClass::inRandomOrder()->first()->id;
            }
        } catch (\Exception $e) {
            // If model doesn't exist or has no records, set to null
            $modelType = null;
        }

        return [
            'user_id' => User::factory(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $this->generateDescription($action, $modelType),
            'properties' => $this->generateProperties($action),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'url' => fake()->randomElement([
                '/admin/dashboard',
                '/admin/courses',
                '/admin/courses/create',
                '/admin/orders',
                '/admin/bookings',
                '/admin/reviews',
                '/admin/blog',
                '/admin/popups',
                '/admin/users',
                '/admin/account/profile',
                '/admin/account/activity-log',
                '/admin/analytics',
            ]),
            'method' => fake()->randomElement(['GET', 'POST', 'PUT', 'DELETE', 'PATCH']),
        ];
    }

    /**
     * Generate description based on action and model type
     */
    private function generateDescription(string $action, ?string $modelType): string
    {
        $modelName = $modelType ? class_basename($modelType) : 'item';

        return match ($action) {
            'created' => "Created new {$modelName}",
            'updated' => "Updated {$modelName} information",
            'deleted' => "Deleted {$modelName}",
            'viewed' => "Viewed {$modelName} details",
            'logged_in' => 'Logged into the system',
            'logged_out' => 'Logged out of the system',
            'password_changed' => 'Changed account password',
            'profile_updated' => 'Updated profile information',
            'file_uploaded' => 'Uploaded file',
            'file_deleted' => 'Deleted file',
            'exported' => 'Exported data',
            'imported' => 'Imported data',
            'published' => "Published {$modelName}",
            'cancelled' => "Cancelled {$modelName}",
            'activated' => "Activated {$modelName}",
            'deactivated' => "Deactivated {$modelName}",
            default => "Performed {$action} action on {$modelName}",
        };
    }

    /**
     * Generate properties based on action type
     */
    private function generateProperties(string $action): array
    {
        return match ($action) {
            'created', 'updated' => [
                'changes' => [
                    'field1' => fake()->word(),
                    'field2' => fake()->sentence(),
                ],
            ],
            'file_uploaded' => [
                'file_name' => fake()->word().'.'.fake()->fileExtension(),
                'file_size' => fake()->numberBetween(1024, 10485760),
                'file_type' => fake()->mimeType(),
            ],
            'exported' => [
                'format' => fake()->randomElement(['CSV', 'Excel', 'PDF']),
                'records_count' => fake()->numberBetween(10, 1000),
            ],
            'imported' => [
                'format' => fake()->randomElement(['CSV', 'Excel']),
                'records_count' => fake()->numberBetween(10, 500),
            ],
            'password_changed' => [
                'password_strength' => fake()->randomElement(['weak', 'medium', 'strong']),
                'changed_via' => fake()->randomElement(['profile', 'admin', 'reset']),
            ],
            'logged_in' => [
                'login_method' => fake()->randomElement(['email', 'google', 'facebook']),
                'remember_me' => fake()->boolean(),
            ],
            'viewed' => [
                'view_duration' => fake()->numberBetween(5, 300),
                'device_type' => fake()->randomElement(['desktop', 'mobile', 'tablet']),
            ],
            default => [],
        };
    }

    /**
     * Create a login activity
     */
    public function login(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'logged_in',
            'description' => 'Logged into the system',
            'model_type' => null,
            'model_id' => null,
            'properties' => [
                'login_method' => fake()->randomElement(['email', 'google', 'facebook']),
                'remember_me' => fake()->boolean(),
            ],
        ]);
    }

    /**
     * Create a logout activity
     */
    public function logout(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'logged_out',
            'description' => 'Logged out of the system',
            'model_type' => null,
            'model_id' => null,
            'properties' => [],
        ]);
    }

    /**
     * Create a profile update activity
     */
    public function profileUpdate(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'profile_updated',
            'description' => 'Updated profile information',
            'model_type' => User::class,
            'model_id' => $attributes['user_id'],
            'properties' => [
                'changes' => [
                    'name' => fake()->name(),
                    'email' => fake()->email(),
                ],
            ],
        ]);
    }

    /**
     * Create a course activity
     */
    public function courseActivity(string $action = 'created'): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => $action,
            'description' => ucfirst($action).' course',
            'model_type' => Course::class,
            'model_id' => Course::inRandomOrder()->first()?->id,
            'properties' => [
                'course_name' => fake()->sentence(3),
                'course_type' => fake()->randomElement(['online', 'offline', 'hybrid']),
            ],
        ]);
    }
}
