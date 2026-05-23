<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsTemplateBlock extends Model
{
    use HasFactory;

    protected $table = 'cms_template_blocks';

    protected $fillable = [
        'template_id',
        'block_type',
        'content',
        'order',
        'width',
    ];

    protected $casts = [
        'content' => 'array',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(CmsTemplate::class, 'template_id');
    }
}
