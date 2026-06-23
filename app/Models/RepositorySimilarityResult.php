<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepositorySimilarityResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_document_id',
        'repository_document_id',
        'similarity_percentage',
        'matched_fingerprints',
        'source_fingerprints',
        'repository_fingerprints',
        'union_fingerprints',
        'k_gram',
        'window_size',
    ];

    protected function casts(): array
    {
        return [
            'similarity_percentage' => 'decimal:2',
            'matched_fingerprints' => 'integer',
            'source_fingerprints' => 'integer',
            'repository_fingerprints' => 'integer',
            'union_fingerprints' => 'integer',
            'k_gram' => 'integer',
            'window_size' => 'integer',
        ];
    }

    public function sourceDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'source_document_id');
    }

    public function repositoryDocument(): BelongsTo
    {
        return $this->belongsTo(RepositoryDocument::class);
    }

    public function matchSegments(): HasMany
    {
        return $this->hasMany(RepositoryMatchSegment::class);
    }
}
