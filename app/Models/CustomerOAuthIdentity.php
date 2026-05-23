<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerOAuthIdentity extends Model
{
    protected $fillable = [
        'customer_id',
        'provider',
        'provider_user_id',
        'token_payload',
    ];

    protected function casts(): array
    {
        return [
            'token_payload' => 'array',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
