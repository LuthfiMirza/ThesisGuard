<?php

namespace App\Jobs;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Services\FingerprintService;
use App\Services\SimilarityService;
use App\Services\TextExtractionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ProcessDocumentSimilarityJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $documentId) {}

    public function handle(
        TextExtractionService $textExtraction,
        FingerprintService $fingerprints,
        SimilarityService $similarity,
    ): void {
        $document = Document::findOrFail($this->documentId);

        try {
            $document->update(['status' => DocumentStatus::PendingAnalysis]);

            $document->update([
                'content' => $textExtraction->extract($document),
            ]);

            $fingerprints->generateAndStore($document->refresh());
            $similarity->compareAgainstRepository($document->refresh());

            $document->update(['status' => DocumentStatus::Analyzed]);
        } catch (Throwable $exception) {
            $document->update([
                'status' => DocumentStatus::Failed,
                'notes' => trim(((string) $document->notes).' Ekstraksi/analisis gagal: '.$exception->getMessage()),
            ]);

            throw $exception;
        }
    }
}
