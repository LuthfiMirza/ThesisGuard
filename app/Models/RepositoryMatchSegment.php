<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepositoryMatchSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'repository_similarity_result_id',
        'hash',
        'source_position',
        'repository_position',
        'source_gram',
        'repository_gram',
        'source_excerpt',
        'repository_excerpt',
    ];

    public function similarityResult(): BelongsTo
    {
        return $this->belongsTo(RepositorySimilarityResult::class, 'repository_similarity_result_id');
    }
}
