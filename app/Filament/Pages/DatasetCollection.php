<?php

namespace App\Filament\Pages;

use App\Models\DatasetCollectionLog;
use App\Models\RepositoryDocument;
use App\Services\AcademicRepositoryIndexerService;
use App\Services\Dataset\CrossrefCollectorService;
use App\Services\Dataset\DatasetPdfDownloader;
use App\Services\Dataset\SemanticScholarCollectorService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class DatasetCollection extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cloud-arrow-down';

    protected static ?string $navigationLabel = 'Dataset Collection';

    protected static ?string $title = 'Dataset Collection';

    protected static ?int $navigationSort = 25;

    protected string $view = 'filament.pages.dataset-collection';

    public function getStats(): array
    {
        return [
            'total_collected' => DatasetCollectionLog::query()->count(),
            'total_downloaded' => DatasetCollectionLog::query()->where('status', 'downloaded')->count(),
            'total_indexed' => DatasetCollectionLog::query()->where('status', 'indexed')->count(),
            'total_failed' => DatasetCollectionLog::query()->where('status', 'failed')->count(),
            'by_source' => DatasetCollectionLog::query()
                ->selectRaw('source, status, count(*) as total')
                ->groupBy('source', 'status')
                ->orderBy('source')
                ->get()
                ->groupBy('source'),
        ];
    }

    public function recentLogs()
    {
        return DatasetCollectionLog::query()->latest()->limit(20)->get();
    }

    public function collectCrossref(array $data, CrossrefCollectorService $collector, DatasetPdfDownloader $downloader): void
    {
        $logs = $collector->collect((string) $data['query'], (int) $data['limit']);

        foreach ($logs as $log) {
            $downloader->download($log);
            sleep(1);
        }

        $this->notifyCollection('Crossref', count($logs));
    }

    public function collectSemanticScholar(array $data, SemanticScholarCollectorService $collector): void
    {
        $logs = $collector->collect((string) $data['query'], (int) $data['limit']);

        $this->notifyCollection('Semantic Scholar', count($logs));
    }

    public function indexDownloaded(AcademicRepositoryIndexerService $indexer): void
    {
        $summary = $indexer->index(config('sais.dataset_repository_path'));

        DatasetCollectionLog::query()
            ->where('status', 'downloaded')
            ->whereNotNull('local_path')
            ->get()
            ->each(function (DatasetCollectionLog $log): void {
                if (RepositoryDocument::query()->where('absolute_path', $log->local_path)->where('status', 'indexed')->exists()) {
                    $log->update(['status' => 'indexed', 'error_message' => null]);
                }
            });

        Notification::make()
            ->title('Index dataset selesai')
            ->body("Indexed: {$summary['indexed']}, skipped: {$summary['skipped']}, failed: {$summary['failed']}.")
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('collectCrossref')
                ->label('Collect from Crossref')
                ->schema($this->collectionForm('sistem informasi'))
                ->action(fn (array $data, CrossrefCollectorService $collector, DatasetPdfDownloader $downloader) => $this->collectCrossref($data, $collector, $downloader)),
            Action::make('collectSemanticScholar')
                ->label('Collect from Semantic Scholar')
                ->schema($this->collectionForm('plagiarism detection'))
                ->action(fn (array $data, SemanticScholarCollectorService $collector) => $this->collectSemanticScholar($data, $collector)),
            Action::make('indexDownloaded')
                ->label('Index All Downloaded')
                ->requiresConfirmation()
                ->action('indexDownloaded'),
        ];
    }

    private function collectionForm(string $defaultQuery): array
    {
        return [
            TextInput::make('query')
                ->label('Query')
                ->default($defaultQuery)
                ->required(),
            TextInput::make('limit')
                ->label('Limit')
                ->numeric()
                ->default(10)
                ->minValue(1)
                ->maxValue(100)
                ->required(),
        ];
    }

    private function notifyCollection(string $source, int $total): void
    {
        Notification::make()
            ->title("Collect {$source} selesai")
            ->body("{$total} metadata berhasil diproses. Cek tabel log untuk status download.")
            ->success()
            ->send();
    }
}
