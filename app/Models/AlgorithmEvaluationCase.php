<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlgorithmEvaluationCase extends Model
{
    use HasFactory;

    protected $fillable = ['algorithm_evaluation_run_id', 'case_name', 'expected_label', 'similarity_percentage', 'matched_fingerprints', 'source_fingerprints', 'target_fingerprints'];

    public function run(): BelongsTo
    {
        return $this->belongsTo(AlgorithmEvaluationRun::class, 'algorithm_evaluation_run_id');
    }
}
