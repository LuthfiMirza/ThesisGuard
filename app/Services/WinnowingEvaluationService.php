<?php

namespace App\Services;

use App\Models\AlgorithmEvaluationRun;
use Illuminate\Support\Facades\File;

class WinnowingEvaluationService
{
    public function __construct(
        private readonly TextPreprocessingService $preprocessing,
        private readonly WinnowingService $winnowing,
        private readonly SimilarityService $similarity,
    ) {}

    public function evaluate(string $path, string $name): AlgorithmEvaluationRun
    {
        $cases = collect(json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR));
        $results = $cases->map(function (array $case): array {
            $sourceFingerprints = $this->winnowing->fingerprints($this->preprocessing->compact($case['source']));
            $targetFingerprints = $this->winnowing->fingerprints($this->preprocessing->compact($case['target']));
            $similarity = $this->similarity->calculate(
                array_column($sourceFingerprints, 'hash'),
                array_column($targetFingerprints, 'hash')
            );

            return [
                'case_name' => $case['name'],
                'expected_label' => $case['expected_label'] ?? null,
                'similarity_percentage' => $similarity['percentage'],
                'matched_fingerprints' => $similarity['matched'],
                'source_fingerprints' => $similarity['source'],
                'target_fingerprints' => $similarity['compared'],
            ];
        });

        $run = AlgorithmEvaluationRun::create([
            'name' => $name,
            'k_gram' => (int) config('winnowing.k_gram'),
            'window_size' => (int) config('winnowing.window_size'),
            'total_cases' => $results->count(),
            'average_similarity' => round((float) $results->avg('similarity_percentage'), 2),
            'highest_similarity' => round((float) $results->max('similarity_percentage'), 2),
            'lowest_similarity' => round((float) $results->min('similarity_percentage'), 2),
            'average_matched_fingerprints' => round((float) $results->avg('matched_fingerprints'), 2),
            'metrics' => [
                'plagiarism_cases' => $results->where('expected_label', 'plagiarism')->count(),
                'non_plagiarism_cases' => $results->where('expected_label', 'non_plagiarism')->count(),
            ],
        ]);

        $run->cases()->createMany($results->all());

        return $run;
    }
}
