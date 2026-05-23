<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClickTracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_type',
        'element_type',
        'element_id',
        'element_name',
        'page_url',
        'referrer_url',
        'user_agent',
        'ip_address',
        'session_id',
        'user_id',
        'customer_id',
        'metadata',
        'clicked_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'clicked_at' => 'datetime',
        ];
    }

    /**
     * Admin or vendor associated with this click when present.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Storefront customer associated with this click when present.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Scope to get clicks by event type
     */
    public function scopeByEventType($query, $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    /**
     * Scope to get clicks by element type
     */
    public function scopeByElementType($query, $elementType)
    {
        return $query->where('element_type', $elementType);
    }

    /**
     * Scope to get clicks for a specific element
     */
    public function scopeForElement($query, $elementType, $elementId)
    {
        return $query->where('element_type', $elementType)
            ->where('element_id', $elementId);
    }

    /**
     * Scope to get clicks within a date range
     */
    public function scopeWithinDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('clicked_at', [$startDate, $endDate]);
    }

    /**
     * Scope to get recent clicks
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('clicked_at', '>=', now()->subDays($days));
    }

    /**
     * Get click statistics for analytics
     */
    public static function getClickStats($eventType = null, $days = 30)
    {
        $query = static::recent($days);

        if ($eventType) {
            $query->byEventType($eventType);
        }

        return $query->selectRaw('
            event_type,
            element_type,
            element_id,
            element_name,
            COUNT(*) as click_count,
            COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
            COUNT(DISTINCT session_id) as unique_sessions
        ')
            ->groupBy(['event_type', 'element_type', 'element_id', 'element_name'])
            ->orderBy('click_count', 'desc')
            ->get();
    }
}
