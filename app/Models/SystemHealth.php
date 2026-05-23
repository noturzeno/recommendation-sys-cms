<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemHealth extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'system_health_metrics';

    protected $fillable = [
        'component',
        'status',
        'status_color',
        'status_text',
        'usage_percentage',
        'metadata',
        'response_time',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'usage_percentage' => 'decimal:2',
        ];
    }

    /**
     * Scope to filter by component
     */
    public function scopeForComponent($query, string $component)
    {
        return $query->where('component', $component);
    }

    /**
     * Scope to filter by status
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get latest health check for each component
     */
    public function scopeLatestForComponents($query)
    {
        return $query->whereIn('id', function ($subquery) {
            $subquery->selectRaw('MAX(id)')
                ->from('system_health_metrics')
                ->groupBy('component');
        })->orderBy('component');
    }

    /**
     * Scope to get recent health metrics
     */
    public function scopeRecent($query, int $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Get latest health status for all components
     */
    public static function getLatestHealthStatus(): array
    {
        $healthStatus = [];
        $components = ['database', 'cache', 'storage', 'memory', 'cpu'];

        foreach ($components as $component) {
            $latest = static::forComponent($component)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($latest) {
                $healthStatus[$component] = [
                    'status' => $latest->status,
                    'status_color' => $latest->status_color,
                    'status_text' => $latest->status_text,
                    'usage_percentage' => $latest->usage_percentage,
                    'response_time' => $latest->response_time,
                    'error_message' => $latest->error_message,
                    'metadata' => $latest->metadata,
                    'checked_at' => $latest->created_at,
                ];
            }
        }

        return $healthStatus;
    }

    /**
     * Store health metric
     */
    public static function storeMetric(
        string $component,
        string $status,
        string $statusColor,
        ?string $statusText = null,
        ?float $usagePercentage = null,
        ?array $metadata = null,
        ?string $responseTime = null,
        ?string $errorMessage = null
    ): self {
        return static::create([
            'component' => $component,
            'status' => $status,
            'status_color' => $statusColor,
            'status_text' => $statusText,
            'usage_percentage' => $usagePercentage,
            'metadata' => $metadata,
            'response_time' => $responseTime,
            'error_message' => $errorMessage,
        ]);
    }
}
