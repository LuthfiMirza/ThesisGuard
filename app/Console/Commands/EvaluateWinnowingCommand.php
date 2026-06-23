<?php

namespace App\Console\Commands;

use App\Services\WinnowingEvaluationService;
use Illuminate\Console\Command;

class EvaluateWinnowingCommand extends Command
{
    protected $signature = 'sais:evaluate-winnowing {--dataset= : Path JSON dataset pengujian} {--name=Evaluasi Winnowing}';

    protected $description = 'Evaluasi performa similarity Winnowing untuk statistik Bab 4 skripsi.';

    public function handle(WinnowingEvaluationService $evaluation): int
    {
        $path = $this->option('dataset') ?: storage_path('app/evaluation-dataset/sample-cases.json');
        $run = $evaluation->evaluate($path, (string) $this->option('name'));

        $this->table(['Metric', 'Value'], [
            ['Total kasus', $run->total_cases],
            ['K-Gram', $run->k_gram],
            ['Window Size', $run->window_size],
            ['Rata-rata Similarity', $run->average_similarity.'%'],
            ['Similarity Tertinggi', $run->highest_similarity.'%'],
            ['Similarity Terendah', $run->lowest_similarity.'%'],
            ['Rata-rata Fingerprint Cocok', $run->average_matched_fingerprints],
        ]);

        return self::SUCCESS;
    }
}
