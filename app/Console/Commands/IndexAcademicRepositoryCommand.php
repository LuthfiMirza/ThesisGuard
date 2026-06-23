<?php

namespace App\Console\Commands;

use App\Services\AcademicRepositoryIndexerService;
use Illuminate\Console\Command;

class IndexAcademicRepositoryCommand extends Command
{
    protected $signature = 'sais:index-repository
        {--path= : Path folder repository akademik}
        {--force : Re-index semua file meskipun hash tidak berubah}';

    protected $description = 'Scan dan index PDF/DOCX repository akademik untuk dataset pembanding SAIS.';

    public function handle(AcademicRepositoryIndexerService $indexer): int
    {
        $path = $this->option('path') ?: config('sais.repository_path');
        $force = (bool) $this->option('force');

        $this->info('Memulai indexing repository akademik.');
        $this->line('Path: '.$path);
        $this->line('Mode: '.($force ? 'force re-index' : 'incremental'));

        $summary = $indexer->index($path, $force, function (string $status, string $file, string $message): void {
            $this->line(sprintf('[%s] %s - %s', $status, $file, $message));
        });

        $this->newLine();
        $this->table(['Metric', 'Value'], [
            ['Scanned', $summary['scanned']],
            ['Indexed', $summary['indexed']],
            ['Skipped', $summary['skipped']],
            ['Failed', $summary['failed']],
            ['Path', $summary['path']],
        ]);

        return $summary['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
