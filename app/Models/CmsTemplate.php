<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsTemplate extends Model
{
    use HasFactory;

    protected $table = 'cms_templates';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function pages(): HasMany
    {
        return $this->hasMany(CmsPage::class, 'template_id');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(CmsTemplateBlock::class, 'template_id')->orderBy('order');
    }

    /**
     * Get activity description for activity logs
     */
    public function getActivityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Created CMS template '{$this->name}'",
            'updated' => "Updated CMS template '{$this->name}'",
            'deleted' => "Deleted CMS template '{$this->name}'",
            'viewed' => "Viewed CMS template '{$this->name}'",
            default => "CMS template '{$this->name}' - {$action}",
        };
    }
}
