<?php

namespace App\Services;

use App\Models\RepositoryDocument;
use App\Models\WinnowingExperimentRun;
use Illuminate\Support\Collection;

class WinnowingExperimentService
{
    private const SCENARIOS = [0, 10, 25, 50, 75];

    public function __construct(
        private readonly TextPreprocessingService $preprocessing,
        private readonly WinnowingService $winnowing,
        private readonly SimilarityService $similarity,
    ) {}

    public function run(string $name, int $limit = 10, ?string $baseText = null): WinnowingExperimentRun
    {
        $documents = $this->sourceTexts($limit, $baseText);
        $cases = collect();
        $indexingTime = 0;
        $similarityTime = 0;

        foreach ($documents as $documentIndex => $text) {
            $startIndexing = hrtime(true);
            $sourceFingerprints = $this->fingerprintText($text);
            $indexingTime += $this->elapsedMs($startIndexing);

            foreach (self::SCENARIOS as $percentage) {
                $modified = $this->modifyText($text, $percentage);
                $startSimilarity = hrtime(true);
                $targetFingerprints = $this->fingerprintText($modified);
                $result = $this->similarity->calculate(
                    array_column($sourceFingerprints, 'hash'),
                    array_column($targetFingerprints, 'hash')
                );
                $processTime = $this->elapsedMs($startSimilarity);
                $similarityTime += $processTime;
                $expectedSimilarity = 100 - $percentage;

                $cases->push([
                    'scenario' => 'dokumen_'.$documentIndex.'_modifikasi_'.$percentage,
                    'modification_percentage' => $percentage,
                    'expected_similarity' => $expectedSimilarity,
                    'similarity_score' => $result['percentage'],
                    'source_fingerprints' => $result['source'],
                    'target_fingerprints' => $result['compared'],
                    'matched_fingerprints' => $result['matched'],
                    'process_time_ms' => $processTime,
                    'accuracy' => $this->accuracy($expectedSimilarity, $result['percentage']),
                ]);
            }
        }

        $run = WinnowingExperimentRun::create([
            'name' => $name,
            'k_gram' => (int) config('winnowing.k_gram'),
            'window_size' => (int) config('winnowing.window_size'),
            'total_cases' => $cases->count(),
            'document_count' => $documents->count(),
            'indexing_time_ms' => $indexingTime,
            'similarity_time_ms' => $similarityTime,
            'average_similarity' => round((float) $cases->avg('similarity_score'), 2),
            'average_accuracy' => round((float) $cases->avg('accuracy'), 2),
            'benchmark' => [
                'documents' => $documents->count(),
                'cases' => $cases->count(),
                'indexing_time_ms' => $indexingTime,
                'similarity_checking_time_ms' => $similarityTime,
                'average_case_time_ms' => round((float) $cases->avg('process_time_ms'), 2),
            ],
        ]);

        $run->cases()->createMany($cases->all());

        return $run;
    }

    /** @return Collection<int, string> */
    private function sourceTexts(int $limit, ?string $baseText): Collection
    {
        if ($baseText !== null && trim($baseText) !== '') {
            return collect([$baseText]);
        }

        $documents = RepositoryDocument::query()
            ->whereNotNull('content')
            ->where('content', '!=', '')
            ->limit($limit)
            ->pluck('content');

        if ($documents->isNotEmpty()) {
            return $documents;
        }

        return collect([
            'Algoritma winnowing adalah metode fingerprinting dokumen yang menggunakan k gram rolling hash dan window minimum untuk mendeteksi kemiripan teks akademik secara kuantitatif.',
        ]);
    }

    /** @return array<int, array{hash:int, position:int, gram:string}> */
    private function fingerprintText(string $text): array
    {
        return $this->winnowing->fingerprints($this->preprocessing->compact($text));
    }

    private function modifyText(string $text, int $percentage): string
    {
        if ($percentage === 0) {
            return $text;
        }

        $words = preg_split('/\s+/u', trim($text)) ?: [];
        $count = count($words);
        $replaceCount = (int) ceil($count * ($percentage / 100));

        for ($index = max(0, $count - $replaceCount); $index < $count; $index++) {
            $words[$index] = 'variasi'.$percentage.'_'.$index;
        }

        return implode(' ', $words);
    }

    private function accuracy(float $expectedSimilarity, float $actualSimilarity): float
    {
        return round(max(0, 100 - abs($expectedSimilarity - $actualSimilarity)), 2);
    }

    private function elapsedMs(int $start): int
    {
        return (int) round((hrtime(true) - $start) / 1_000_000);
    }
}
