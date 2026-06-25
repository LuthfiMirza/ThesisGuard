<?php

namespace App\Console\Commands;

use App\Models\DatasetCollectionLog;
use App\Services\Dataset\DatasetPdfDownloader;
use Illuminate\Console\Command;

class DownloadPendingDatasetCommand extends Command
{
    protected $signature = 'sais:download-pending';

    protected $description = 'Retry pending SAIS dataset PDF downloads.';

    public function handle(DatasetPdfDownloader $downloader): int
    {
        $logs = DatasetCollectionLog::query()
            ->where('status', 'pending')
            ->whereNotNull('pdf_url')
            ->get();

        $bar = $this->output->createProgressBar($logs->count());
        $bar->start();

        foreach ($logs as $log) {
            $downloader->download($log);
            $bar->advance();
            sleep(1);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Retry download selesai.');

        return self::SUCCESS;
    }
}
