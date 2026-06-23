<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlgorithmEvaluationRun extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'k_gram', 'window_size', 'total_cases', 'average_similarity', 'highest_similarity', 'lowest_similarity', 'average_matched_fingerprints', 'metrics'];

    protected function casts(): array
    {
        return ['metrics' => 'array'];
    }

    public function cases(): HasMany
    {
        return $this->hasMany(AlgorithmEvaluationCase::class);
    }
}
