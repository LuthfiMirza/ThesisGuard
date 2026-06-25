<?php

namespace App\Console\Commands;

use App\Models\DatasetCollectionLog;
use App\Services\Dataset\CrossrefCollectorService;
use App\Services\Dataset\DatasetPdfDownloader;
use Illuminate\Console\Command;
use Throwable;

class CollectBulkDatasetCommand extends Command
{
    protected $signature = 'sais:collect-bulk';

    protected $description = 'Collect SAIS dataset metadata and PDFs from multiple Crossref queries.';

    /** @var array<int, string> */
    private array $queries = [
        'sistem informasi',
        'kecerdasan buatan',
        'machine learning',
        'pengolahan citra digital',
        'keamanan jaringan komputer',
        'basis data',
        'rekayasa perangkat lunak',
        'algoritma pemrograman',
        'jaringan komputer',
        'data mining',
        'e-commerce',
        'sistem pakar',
        'pengolahan bahasa alami',
        'computer vision',
        'internet of things',
    ];

    public function handle(CrossrefCollectorService $crossref, DatasetPdfDownloader $downloader): int
    {
        $totalMetadata = 0;
        $totalDownloaded = 0;
        $queryCount = count($this->queries);

        foreach ($this->queries as $index => $query) {
            $this->info('Query '.($index + 1)."/{$queryCount}: {$query}...");

            try {
                $logs = $crossref->collect($query, 30);
            } catch (Throwable $exception) {
                $this->error('Failed: '.$exception->getMessage());
                $this->newLine();
                $this->sleepBetweenQueries($index, $queryCount);

                continue;
            }

            foreach ($logs as $log) {
                if ($log->pdf_url && $log->status !== 'downloaded') {
                    $downloader->download($log);
                    sleep(1);
                }
            }

            $freshLogs = DatasetCollectionLog::query()
                ->whereKey(collect($logs)->pluck('id')->all())
                ->get();

            $metadata = $freshLogs->count();
            $downloaded = $freshLogs->where('status', 'downloaded')->count();
            $failed = $freshLogs->where('status', 'failed')->count();

            $totalMetadata += $metadata;
            $totalDownloaded += $downloaded;

            $this->line("Downloaded: {$downloaded}, Failed: {$failed}");
            $this->newLine();

            $this->sleepBetweenQueries($index, $queryCount);
        }

        $this->info("Total downloaded: {$totalDownloaded} dari {$totalMetadata} metadata");

        return self::SUCCESS;
    }

    private function sleepBetweenQueries(int $index, int $queryCount): void
    {
        if ($index < $queryCount - 1) {
            sleep(3);
        }
    }
}
