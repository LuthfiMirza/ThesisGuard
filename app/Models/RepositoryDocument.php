<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepositoryDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'original_filename',
        'relative_path',
        'absolute_path',
        'extension',
        'mime_type',
        'size_bytes',
        'sha256_hash',
        'content',
        'status',
        'notes',
        'indexed_at',
    ];

    protected function casts(): array
    {
        return [
            'indexed_at' => 'datetime',
        ];
    }

    public function fingerprints(): HasMany
    {
        return $this->hasMany(RepositoryFingerprint::class);
    }

    public function similarityResults(): HasMany
    {
        return $this->hasMany(RepositorySimilarityResult::class);
    }
}
