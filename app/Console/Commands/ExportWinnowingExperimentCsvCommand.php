<?php

namespace App\Console\Commands;

use App\Models\WinnowingExperimentRun;
use Illuminate\Console\Command;

class ExportWinnowingExperimentCsvCommand extends Command
{
    protected $signature = 'sais:export-experiment-csv {run_id} {--path= : Output CSV path}';

    protected $description = 'Export hasil eksperimen Winnowing ke CSV untuk analisis Bab 4 dan Bab 5.';

    public function handle(): int
    {
        $run = WinnowingExperimentRun::query()->with('cases')->findOrFail($this->argument('run_id'));
        $path = $this->option('path') ?: storage_path('app/experiments/winnowing-experiment-'.$run->id.'.csv');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $handle = fopen($path, 'w');
        fputcsv($handle, ['run_id', 'scenario', 'modification_percentage', 'expected_similarity', 'similarity_score', 'source_fingerprints', 'target_fingerprints', 'matched_fingerprints', 'process_time_ms', 'accuracy']);

        foreach ($run->cases as $case) {
            fputcsv($handle, [$run->id, $case->scenario, $case->modification_percentage, $case->expected_similarity, $case->similarity_score, $case->source_fingerprints, $case->target_fingerprints, $case->matched_fingerprints, $case->process_time_ms, $case->accuracy]);
        }

        fclose($handle);
        $this->info('CSV exported: '.$path);

        return self::SUCCESS;
    }
}
