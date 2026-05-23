<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
        'url',
        'method',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    /**
     * Get the admin user who performed the activity (nullable for customer-only logs).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the storefront customer who performed the activity (nullable for admin-only logs).
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the model that was affected by the activity
     */
    public function model(): MorphTo
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }

    /**
     * Scope to get activities for a specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to get activities by action
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to get activities for a specific model
     */
    public function scopeForModel($query, $modelType, $modelId = null)
    {
        $query = $query->where('model_type', $modelType);

        if ($modelId) {
            $query->where('model_id', $modelId);
        }

        return $query;
    }

    /**
     * Scope to get recent activities
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Get activity icon based on action
     */
    public function getIconAttribute(): string
    {
        return match ($this->action) {
            'created' => 'fas fa-plus-circle text-green-600',
            'updated' => 'fas fa-edit text-primary',
            'deleted' => 'fas fa-trash text-red-600',
            'viewed' => 'fas fa-eye text-gray-600',
            'logged_in' => 'fas fa-sign-in-alt text-green-600',
            'logged_out' => 'fas fa-sign-out-alt text-red-600',
            'password_changed' => 'fas fa-key text-orange-600',
            'password_reset' => 'fas fa-key text-green-600',
            'password_reset_requested' => 'fas fa-envelope text-blue-600',
            'password_reset_failed' => 'fas fa-exclamation-triangle text-red-600',
            'profile_updated' => 'fas fa-user -edit text-primary',
            'file_uploaded' => 'fas fa-upload text-purple-600',
            'file_deleted' => 'fas fa-trash text-red-600',
            'sessions_logged_out' => 'fas fa-sign-out-alt text-orange-600',
            'exported' => 'fas fa-download text-green-600',
            'imported' => 'fas fa-upload text-primary',
            default => 'fas fa-circle text-gray-600',
        };
    }

    /**
     * Get activity color based on action
     */
    public function getColorAttribute(): string
    {
        return match ($this->action) {
            'created' => 'green',
            'updated' => 'blue',
            'deleted' => 'red',
            'viewed' => 'gray',
            'logged_in' => 'green',
            'logged_out' => 'red',
            'password_changed' => 'orange',
            'password_reset' => 'green',
            'password_reset_requested' => 'blue',
            'password_reset_failed' => 'red',
            'profile_updated' => 'blue',
            'file_uploaded' => 'purple',
            'file_deleted' => 'red',
            'sessions_logged_out' => 'orange',
            'exported' => 'green',
            'imported' => 'blue',
            default => 'gray',
        };
    }
}
