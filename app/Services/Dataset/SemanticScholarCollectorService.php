<?php

namespace App\Services\Dataset;

use App\Models\DatasetCollectionLog;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class SemanticScholarCollectorService
{
    public function __construct(private readonly DatasetPdfDownloader $downloader) {}

    /** @return array<int, DatasetCollectionLog> */
    public function collect(string $query, int $limit, bool $download = true): array
    {
        sleep(1);

        $response = $this->search($query, $limit);

        if ($response->status() === 429) {
            return [$this->logRateLimitFailure($query)];
        }

        $response = $response->throw()->json();

        return collect(Arr::get($response, 'data', []))
            ->filter(fn (array $paper): bool => filled(Arr::get($paper, 'openAccessPdf.url')))
            ->map(function (array $paper) use ($download): DatasetCollectionLog {
                $log = DatasetCollectionLog::query()->updateOrCreate(
                    [
                        'source' => 'semantic_scholar',
                        'external_id' => $paper['paperId'] ?? null,
                    ],
                    [
                        'title' => $paper['title'] ?? 'Untitled Semantic Scholar paper',
                        'authors' => collect($paper['authors'] ?? [])->pluck('name')->filter()->implode('; ') ?: null,
                        'year' => $paper['year'] ?? null,
                        'abstract' => $paper['abstract'] ?? null,
                        'pdf_url' => Arr::get($paper, 'openAccessPdf.url'),
                        'status' => 'pending',
                        'error_message' => null,
                    ]
                );

                return $download ? $this->downloader->download($log) : $log;
            })
            ->values()
            ->all();
    }

    private function search(string $query, int $limit): Response
    {
        $attempt = 0;

        do {
            $response = Http::timeout(30)
                ->get('https://api.semanticscholar.org/graph/v1/paper/search', [
                    'query' => $query,
                    'fields' => 'title,authors,year,abstract,openAccessPdf',
                    'limit' => min($limit, 100),
                ]);

            if ($response->status() !== 429 || $attempt >= 3) {
                return $response;
            }

            $attempt++;
            usleep($this->retryDelayMilliseconds($attempt, $response) * 1000);
        } while (true);
    }

    private function retryDelayMilliseconds(int $attempt, Response $response): int
    {
        $retryAfter = $response->header('Retry-After');

        if ($retryAfter !== null) {
            if (is_numeric($retryAfter)) {
                return max(0, (int) $retryAfter * 1000);
            }

            $retryAt = strtotime($retryAfter);

            if ($retryAt !== false) {
                return max(0, ($retryAt - time()) * 1000);
            }
        }

        return (2 ** $attempt * 1000) + random_int(0, 500);
    }

    private function logRateLimitFailure(string $query): DatasetCollectionLog
    {
        return DatasetCollectionLog::query()->create([
            'source' => 'semantic_scholar',
            'external_id' => null,
            'title' => 'Semantic Scholar search: '.$query,
            'authors' => null,
            'year' => null,
            'abstract' => null,
            'pdf_url' => null,
            'status' => 'failed',
            'error_message' => 'Rate limited after 3 retries',
        ]);
    }
}
