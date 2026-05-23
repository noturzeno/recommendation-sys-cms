<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsPageBlock extends Model
{
    use HasFactory;

    protected $table = 'cms_page_blocks';

    protected $fillable = [
        'page_id',
        'block_type',
        'content',
        'order',
        'width',
        'note',
        'visibility_rules',
    ];

    protected $casts = [
        'content' => 'array',
        'visibility_rules' => 'array',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(CmsPage::class, 'page_id');
    }
}
