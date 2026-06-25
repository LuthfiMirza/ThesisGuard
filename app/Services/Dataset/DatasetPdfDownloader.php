<?php

namespace App\Services\Dataset;

use App\Models\DatasetCollectionLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class DatasetPdfDownloader
{
    public function download(DatasetCollectionLog $log): DatasetCollectionLog
    {
        if (! $log->pdf_url) {
            return $this->fail($log, 'PDF URL tidak tersedia.');
        }

        try {
            File::ensureDirectoryExists(config('sais.dataset_repository_path'));

            $response = Http::timeout(60)
                ->withHeaders(['User-Agent' => $this->userAgent()])
                ->get($log->pdf_url);

            if (! $response->successful()) {
                return $this->fail($log, 'Download gagal dengan HTTP '.$response->status());
            }

            $body = $response->body();

            if ($body === '' || ! str_starts_with(ltrim($body), '%PDF')) {
                return $this->fail($log, 'Response bukan file PDF valid.');
            }

            $filename = $this->filename($log);
            $absolutePath = rtrim(config('sais.dataset_repository_path'), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$filename;
            file_put_contents($absolutePath, $body);

            $log->update([
                'local_path' => $absolutePath,
                'status' => 'downloaded',
                'error_message' => null,
            ]);
        } catch (Throwable $exception) {
            return $this->fail($log, $exception->getMessage());
        }

        return $log->refresh();
    }

    private function fail(DatasetCollectionLog $log, string $message): DatasetCollectionLog
    {
        $log->update([
            'status' => 'failed',
            'error_message' => $message,
        ]);

        return $log->refresh();
    }

    private function filename(DatasetCollectionLog $log): string
    {
        $identifier = $log->external_id ?: (string) $log->id;
        $prefix = Str::slug($log->source.'-'.$identifier);
        $title = Str::slug(Str::limit($log->title, 80, '')) ?: 'paper';

        return Str::limit($prefix.'-'.$title, 180, '').'.pdf';
    }

    private function userAgent(): string
    {
        return 'SAIS dataset collector (mailto:'.config('sais.crossref_mailto').')';
    }
}
