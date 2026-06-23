<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepositoryFingerprint extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'repository_document_id',
        'hash',
        'position',
        'k_gram',
        'window_size',
        'gram',
    ];

    protected function casts(): array
    {
        return [
            'hash' => 'integer',
            'position' => 'integer',
            'k_gram' => 'integer',
            'window_size' => 'integer',
        ];
    }

    public function repositoryDocument(): BelongsTo
    {
        return $this->belongsTo(RepositoryDocument::class);
    }
}
