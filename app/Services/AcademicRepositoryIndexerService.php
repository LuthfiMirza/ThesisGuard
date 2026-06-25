<?php

namespace App\Services;

use App\Models\RepositoryDocument;
use Illuminate\Support\Facades\File;
use SplFileInfo;
use Throwable;

class AcademicRepositoryIndexerService
{
    public function __construct(
        private readonly TextExtractionService $textExtraction,
        private readonly TextPreprocessingService $preprocessing,
        private readonly WinnowingService $winnowing,
    ) {}

    /** @return array{scanned:int,indexed:int,failed:int,skipped:int,path:string} */
    public function index(?string $path = null, bool $force = false, ?callable $logger = null): array
    {
        $rootPath = $path ?: config('sais.repository_path');

        if (! is_dir($rootPath)) {
            File::ensureDirectoryExists($rootPath);
        }

        $summary = [
            'scanned' => 0,
            'indexed' => 0,
            'failed' => 0,
            'skipped' => 0,
            'path' => $rootPath,
        ];

        foreach (File::allFiles($rootPath) as $file) {
            if (! $this->isSupported($file)) {
                continue;
            }

            $summary['scanned']++;
            $relativePath = $this->relativePath($rootPath, $file->getPathname());
            $hash = hash_file('sha256', $file->getPathname());
            $existing = RepositoryDocument::query()->where('relative_path', $relativePath)->first();

            if (! $force && $existing?->sha256_hash === $hash && $existing->fingerprints()->exists()) {
                $summary['skipped']++;
                if ($logger !== null) {
                    $logger('SKIP', $relativePath, 'Tidak berubah sejak indexing terakhir.');
                }

                continue;
            }

            try {
                $repositoryDocument = RepositoryDocument::query()->updateOrCreate(
                    ['relative_path' => $relativePath],
                    [
                        'title' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                        'original_filename' => $file->getFilename(),
                        'absolute_path' => $file->getPathname(),
                        'extension' => strtolower($file->getExtension()),
                        'mime_type' => File::mimeType($file->getPathname()),
                        'size_bytes' => $file->getSize(),
                        'sha256_hash' => $hash,
                        'status' => 'indexing',
                        'notes' => null,
                    ]
                );

                $content = $this->textExtraction->extractPath($file->getPathname(), $file->getExtension());
                $repositoryDocument->update([
                    'content' => $content,
                    'status' => 'indexed',
                    'indexed_at' => now(),
                ]);

                $this->storeFingerprints($repositoryDocument, $content);
                $summary['indexed']++;
                if ($logger !== null) {
                    $logger('INDEXED', $relativePath, 'Fingerprint tersimpan: '.$repositoryDocument->fingerprints()->count());
                }
            } catch (Throwable $exception) {
                $summary['failed']++;
                RepositoryDocument::query()->updateOrCreate(
                    ['relative_path' => $relativePath],
                    [
                        'title' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                        'original_filename' => $file->getFilename(),
                        'absolute_path' => $file->getPathname(),
                        'extension' => strtolower($file->getExtension()),
                        'mime_type' => File::mimeType($file->getPathname()),
                        'size_bytes' => $file->getSize(),
                        'sha256_hash' => $hash,
                        'status' => 'failed',
                        'notes' => $exception->getMessage(),
                    ]
                );
                if ($logger !== null) {
                    $logger('FAILED', $relativePath, $exception->getMessage());
                }
            }
        }

        return $summary;
    }

    private function storeFingerprints(RepositoryDocument $repositoryDocument, string $content): void
    {
        $normalizedText = $this->preprocessing->compact($content);
        $fingerprints = $this->winnowing->fingerprints($normalizedText);
        $kGram = (int) config('winnowing.k_gram');
        $windowSize = (int) config('winnowing.window_size');

        $repositoryDocument->fingerprints()->delete();

        foreach (array_chunk($fingerprints, 500) as $chunk) {
            $repositoryDocument->fingerprints()->createMany(array_map(fn (array $fingerprint): array => [
                'hash' => $fingerprint['hash'],
                'position' => $fingerprint['position'],
                'k_gram' => $kGram,
                'window_size' => $windowSize,
                'gram' => $fingerprint['gram'],
            ], $chunk));
        }
    }

    private function isSupported(SplFileInfo $file): bool
    {
        return in_array(strtolower($file->getExtension()), ['pdf', 'docx'], true);
    }

    private function relativePath(string $rootPath, string $filePath): string
    {
        return ltrim(str_replace(realpath($rootPath) ?: $rootPath, '', $filePath), DIRECTORY_SEPARATOR);
    }
}
