<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assignment_id',
        'title',
        'original_filename',
        'stored_filename',
        'storage_disk',
        'storage_path',
        'mime_type',
        'extension',
        'size_bytes',
        'sha256_hash',
        'content',
        'status',
        'notes',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => DocumentStatus::class,
            'uploaded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function fingerprints(): HasMany
    {
        return $this->hasMany(Fingerprint::class);
    }

    public function similarityResults(): HasMany
    {
        return $this->hasMany(SimilarityResult::class, 'source_document_id');
    }

    public function repositorySimilarityResults(): HasMany
    {
        return $this->hasMany(RepositorySimilarityResult::class, 'source_document_id');
    }

    public function publicUrl(): string
    {
        return Storage::disk($this->storage_disk)->url($this->storage_path);
    }
}
