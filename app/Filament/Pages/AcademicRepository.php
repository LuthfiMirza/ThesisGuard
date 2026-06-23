<?php

namespace App\Filament\Pages;

use App\Models\RepositoryDocument;
use App\Models\RepositoryFingerprint;
use App\Services\AcademicRepositoryIndexerService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AcademicRepository extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Repository Akademik';

    protected static ?string $title = 'Repository Akademik';

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.pages.academic-repository';

    /** @var array<int, string> */
    public array $logs = [];

    public function getStats(): array
    {
        return [
            'total_documents' => RepositoryDocument::query()->count(),
            'total_fingerprints' => RepositoryFingerprint::query()->count(),
            'last_indexed_at' => RepositoryDocument::query()->max('indexed_at'),
            'repository_path' => config('sais.repository_path'),
            'failed_documents' => RepositoryDocument::query()->where('status', 'failed')->count(),
        ];
    }

    public function reindex(AcademicRepositoryIndexerService $indexer): void
    {
        $this->logs = [];

        $summary = $indexer->index(null, true, function (string $status, string $file, string $message): void {
            $this->logs[] = sprintf('[%s] %s - %s', $status, $file, $message);
        });

        Notification::make()
            ->title('Re-index repository selesai')
            ->body("Indexed: {$summary['indexed']}, skipped: {$summary['skipped']}, failed: {$summary['failed']}.")
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reindex')
                ->label('Re-index Repository')
                ->requiresConfirmation()
                ->action('reindex'),
        ];
    }
}
