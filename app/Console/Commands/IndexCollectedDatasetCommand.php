<?php

namespace App\Console\Commands;

use App\Models\DatasetCollectionLog;
use App\Models\RepositoryDocument;
use App\Services\AcademicRepositoryIndexerService;
use Illuminate\Console\Command;

class IndexCollectedDatasetCommand extends Command
{
    protected $signature = 'sais:index-collected {--force : Re-index file yang sudah pernah diproses}';

    protected $description = 'Index downloaded SAIS dataset PDFs into the academic repository fingerprints.';

    public function handle(AcademicRepositoryIndexerService $indexer): int
    {
        $statuses = (bool) $this->option('force') ? ['downloaded', 'indexed'] : ['downloaded'];

        $pending = DatasetCollectionLog::query()
            ->whereIn('status', $statuses)
            ->whereNotNull('local_path')
            ->count();

        if ($pending === 0) {
            $this->info('Tidak ada dataset downloaded yang perlu di-index.');

            return self::SUCCESS;
        }

        $this->info('Indexing downloaded dataset dari: '.config('sais.dataset_repository_path'));

        $summary = $indexer->index(
            config('sais.dataset_repository_path'),
            (bool) $this->option('force'),
            fn (string $status, string $file, string $message) => $this->line("[{$status}] {$file} - {$message}")
        );

        DatasetCollectionLog::query()
            ->whereIn('status', $statuses)
            ->whereNotNull('local_path')
            ->get()
            ->each(function (DatasetCollectionLog $log): void {
                if (RepositoryDocument::query()->where('absolute_path', $log->local_path)->where('status', 'indexed')->exists()) {
                    $log->update(['status' => 'indexed', 'error_message' => null]);
                }
            });

        $this->info("Selesai. Indexed: {$summary['indexed']}, skipped: {$summary['skipped']}, failed: {$summary['failed']}.");

        return self::SUCCESS;
    }
}
