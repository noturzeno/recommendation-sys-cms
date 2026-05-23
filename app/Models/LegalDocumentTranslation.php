<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalDocumentTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'legal_document_id',
        'locale',
        'description',
    ];

    /**
     * Get the legal document that owns the translation.
     */
    public function legalDocument(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }
}
