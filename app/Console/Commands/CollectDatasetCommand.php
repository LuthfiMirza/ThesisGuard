<?php

namespace App\Console\Commands;

use App\Models\DatasetCollectionLog;
use App\Services\Dataset\CrossrefCollectorService;
use App\Services\Dataset\DatasetPdfDownloader;
use App\Services\Dataset\SemanticScholarCollectorService;
use Illuminate\Console\Command;
use InvalidArgumentException;

class CollectDatasetCommand extends Command
{
    protected $signature = 'sais:collect-dataset
        {--source=semantic_scholar : Source dataset: crossref atau semantic_scholar}
        {--query= : Query/topik pencarian}
        {--limit=10 : Jumlah maksimum hasil}';

    protected $description = 'Collect open access research PDFs from public APIs for SAIS repository dataset.';

    public function handle(
        CrossrefCollectorService $crossref,
        SemanticScholarCollectorService $semanticScholar,
        DatasetPdfDownloader $downloader,
    ): int {
        $source = (string) $this->option('source');
        $query = (string) $this->option('query');
        $limit = max(1, (int) $this->option('limit'));

        if ($query === '') {
            $this->error('Option --query wajib diisi.');

            return self::FAILURE;
        }

        $this->info("Collecting {$limit} records from {$source} for query: {$query}");

        try {
            $logs = match ($source) {
                'crossref' => $crossref->collect($query, $limit),
                'semantic_scholar' => $semanticScholar->collect($query, $limit),
                default => throw new InvalidArgumentException('Source harus crossref atau semantic_scholar.'),
            };
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $bar = $this->output->createProgressBar(count($logs));
        $bar->start();

        foreach ($logs as $log) {
            if ($source === 'crossref' && $log->pdf_url && $log->status !== 'downloaded') {
                $downloader->download($log);
                sleep(1);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(['Status', 'Total'], DatasetCollectionLog::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get()
            ->map(fn ($row): array => [$row->status, $row->total])
            ->all());

        return self::SUCCESS;
    }
}
