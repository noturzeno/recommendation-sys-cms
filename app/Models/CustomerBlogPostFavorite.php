<?php

namespace App\Models;

use Database\Factories\CustomerBlogPostFavoriteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerBlogPostFavorite extends Model
{
    use HasFactory;

    protected $table = 'customer_blog_post_favorites';

    protected $fillable = [
        'customer_id',
        'blog_post_id',
        'favorited_at',
    ];

    protected function casts(): array
    {
        return [
            'favorited_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function blogPost(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }

    protected static function newFactory(): CustomerBlogPostFavoriteFactory
    {
        return CustomerBlogPostFavoriteFactory::new();
    }
}
