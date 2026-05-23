<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsPage extends Model
{
    use HasFactory;

    protected $table = 'cms_pages';

    protected $fillable = [
        'title',
        'slug',
        'author_id',
        'template_id',
        'status',
        'seo_title',
        'seo_description',
        'published_at',
        'custom_css',
        'body_bg_color',
        'card_bg_color',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CmsTemplate::class, 'template_id');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(CmsPageBlock::class, 'page_id')->orderBy('order');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Check if the page is scheduled to be published.
     */
    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->status === 'draft';
    }

    /**
     * Check if the page is scheduled for future publication.
     */
    public function isScheduledForFuture(): bool
    {
        if (! $this->published_at) {
            return false;
        }

        return $this->published_at->isFuture() && $this->status === 'draft';
    }

    /**
     * Check if the page is ready to be published (scheduled time has passed).
     */
    public function isReadyToPublish(): bool
    {
        if (! $this->published_at || $this->status !== 'draft') {
            return false;
        }

        return $this->published_at->isPast() || $this->published_at->isCurrentMinute();
    }

    /**
     * Scope a query to only include scheduled pages.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'draft')
            ->whereNotNull('published_at');
    }

    /**
     * Scope a query to only include pages ready to be published.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeReadyToPublish($query)
    {
        return $query->where('status', 'draft')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Get activity description for activity logs
     */
    public function getActivityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Created CMS page '{$this->title}'",
            'updated' => "Updated CMS page '{$this->title}'",
            'deleted' => "Deleted CMS page '{$this->title}'",
            'viewed' => "Viewed CMS page '{$this->title}'",
            'published' => "Published CMS page '{$this->title}'",
            default => "CMS page '{$this->title}' - {$action}",
        };
    }
}
