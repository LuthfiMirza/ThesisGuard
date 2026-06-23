<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WinnowingExperimentRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'k_gram', 'window_size', 'total_cases', 'document_count',
        'indexing_time_ms', 'similarity_time_ms', 'average_similarity',
        'average_accuracy', 'benchmark',
    ];

    protected function casts(): array
    {
        return ['benchmark' => 'array'];
    }

    public function cases(): HasMany
    {
        return $this->hasMany(WinnowingExperimentCase::class);
    }
}
