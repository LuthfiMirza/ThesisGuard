<?php

namespace App\Console\Commands;

use App\Services\WinnowingExperimentService;
use Illuminate\Console\Command;

class RunWinnowingExperimentCommand extends Command
{
    protected $signature = 'sais:run-experiment {--name=Eksperimen Winnowing} {--limit=10 : Jumlah dokumen repository yang diuji}';

    protected $description = 'Menjalankan eksperimen skenario modifikasi dokumen untuk validasi penelitian Winnowing.';

    public function handle(WinnowingExperimentService $experiments): int
    {
        $run = $experiments->run((string) $this->option('name'), (int) $this->option('limit'));

        $this->table(['Metric', 'Value'], [
            ['Run ID', $run->id],
            ['Total Dokumen', $run->document_count],
            ['Total Kasus', $run->total_cases],
            ['Rata-rata Similarity', $run->average_similarity.'%'],
            ['Rata-rata Akurasi', $run->average_accuracy.'%'],
            ['Waktu Indexing', $run->indexing_time_ms.' ms'],
            ['Waktu Similarity Checking', $run->similarity_time_ms.' ms'],
        ]);

        return self::SUCCESS;
    }
}
