<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WinnowingExperimentCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'winnowing_experiment_run_id', 'scenario', 'modification_percentage',
        'expected_similarity', 'similarity_score', 'source_fingerprints',
        'target_fingerprints', 'matched_fingerprints', 'process_time_ms', 'accuracy',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(WinnowingExperimentRun::class, 'winnowing_experiment_run_id');
    }
}
