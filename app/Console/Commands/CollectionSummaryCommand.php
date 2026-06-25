<?php

namespace App\Console\Commands;

use App\Models\DatasetCollectionLog;
use Illuminate\Console\Command;

class CollectionSummaryCommand extends Command
{
    protected $signature = 'sais:collection-summary';

    protected $description = 'Show SAIS dataset collection status summary.';

    public function handle(): int
    {
        $summary = [
            ['downloaded', $this->countStatus('downloaded')],
            ['pending', $this->countStatus('pending')],
            ['indexed', $this->countStatus('indexed')],
            ['failed (404)', $this->countFailedLike('HTTP 404')],
            ['failed (403)', $this->countFailedLike('HTTP 403')],
            ['failed (other)', $this->countFailedOther()],
        ];

        $this->table(['Status', 'Total'], $summary);

        $totalMetadata = DatasetCollectionLog::query()->count();
        $readyToIndex = DatasetCollectionLog::query()
            ->where('status', 'downloaded')
            ->whereNotNull('local_path')
            ->count();

        $this->line("Total metadata collected: {$totalMetadata}");
        $this->line("Ready to index: {$readyToIndex}");

        return self::SUCCESS;
    }

    private function countStatus(string $status): int
    {
        return DatasetCollectionLog::query()->where('status', $status)->count();
    }

    private function countFailedLike(string $message): int
    {
        return DatasetCollectionLog::query()
            ->where('status', 'failed')
            ->where('error_message', 'like', "%{$message}%")
            ->count();
    }

    private function countFailedOther(): int
    {
        return DatasetCollectionLog::query()
            ->where('status', 'failed')
            ->where(function ($query): void {
                $query->whereNull('error_message')
                    ->orWhere(function ($query): void {
                        $query->where('error_message', 'not like', '%HTTP 404%')
                            ->where('error_message', 'not like', '%HTTP 403%');
                    });
            })
            ->count();
    }
}
