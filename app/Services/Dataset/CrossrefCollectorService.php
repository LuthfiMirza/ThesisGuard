<?php

namespace App\Services\Dataset;

use App\Models\DatasetCollectionLog;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class CrossrefCollectorService
{
    /** @return array<int, DatasetCollectionLog> */
    public function collect(string $query, int $limit): array
    {
        sleep(1);

        $response = Http::timeout(30)
            ->withHeaders(['User-Agent' => 'SAIS dataset collector (mailto:'.config('sais.crossref_mailto').')'])
            ->get('https://api.crossref.org/works', [
                'query' => $query,
                'filter' => 'has-full-text:true',
                'rows' => $limit,
                'mailto' => config('sais.crossref_mailto'),
            ])
            ->throw()
            ->json();

        return collect(Arr::get($response, 'message.items', []))
            ->map(fn (array $item): ?DatasetCollectionLog => $this->store($item))
            ->filter()
            ->values()
            ->all();
    }

    private function store(array $item): ?DatasetCollectionLog
    {
        $externalId = $item['DOI'] ?? null;

        if ($externalId && DatasetCollectionLog::query()
            ->where('source', 'crossref')
            ->where('external_id', $externalId)
            ->exists()) {
            return null;
        }

        $pdfUrl = $this->pdfUrl($item);

        return DatasetCollectionLog::query()->updateOrCreate(
            [
                'source' => 'crossref',
                'external_id' => $externalId,
            ],
            [
                'title' => $item['title'][0] ?? 'Untitled Crossref work',
                'authors' => $this->authors($item['author'] ?? []),
                'year' => Arr::get($item, 'issued.date-parts.0.0'),
                'abstract' => isset($item['abstract']) ? trim(strip_tags($item['abstract'])) : null,
                'pdf_url' => $pdfUrl,
                'status' => 'pending',
                'error_message' => null,
            ]
        );
    }

    private function pdfUrl(array $item): ?string
    {
        $links = $item['link'] ?? [];

        foreach ($links as $link) {
            $contentType = $link['content-type'] ?? null;
            $url = $link['URL'] ?? null;

            if ($url && $contentType === 'application/pdf') {
                return $url;
            }
        }

        foreach ($links as $link) {
            $intendedApplication = $link['intended-application'] ?? null;
            $url = $link['URL'] ?? null;

            if ($url && $intendedApplication === 'text-mining') {
                return $url;
            }
        }

        return null;
    }

    private function authors(array $authors): ?string
    {
        $names = collect($authors)
            ->map(fn (array $author): string => trim(($author['given'] ?? '').' '.($author['family'] ?? '')))
            ->filter()
            ->values();

        return $names->isEmpty() ? null : $names->implode('; ');
    }
}
