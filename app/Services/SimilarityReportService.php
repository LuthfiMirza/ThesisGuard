<?php

namespace App\Services;

use App\Models\Document;
use App\Models\RepositoryDocument;
use App\Models\RepositorySimilarityResult;
use App\Models\SimilarityResult;
use App\Models\User;
use Illuminate\Support\Collection;

class SimilarityReportService
{
    /** @return array{label:string, color:string, description:string} */
    public function status(float $percentage): array
    {
        if ($percentage >= 75) {
            return [
                'label' => 'Terindikasi Plagiarisme',
                'color' => 'red',
                'description' => 'Kemiripan sangat tinggi dan perlu pemeriksaan substansi secara serius.',
            ];
        }

        if ($percentage >= 50) {
            return [
                'label' => 'Tinggi',
                'color' => 'orange',
                'description' => 'Kemiripan tinggi; mahasiswa disarankan meninjau ulang kutipan dan parafrasa.',
            ];
        }

        if ($percentage >= 25) {
            return [
                'label' => 'Perlu Review',
                'color' => 'amber',
                'description' => 'Ada kemiripan yang perlu ditinjau, terutama pada bagian yang beririsan.',
            ];
        }

        return [
            'label' => 'Aman',
            'color' => 'green',
            'description' => 'Kemiripan rendah berdasarkan fingerprint Winnowing yang tersimpan.',
        ];
    }

    /** @return array<string, mixed> */
    public function documentReport(Document $document, int $limit = 10): array
    {
        $results = $document->similarityResults()
            ->with(['comparedDocument.user', 'comparedDocument.assignment.course'])
            ->orderByDesc('similarity_percentage')
            ->orderByDesc('matched_fingerprints')
            ->limit($limit)
            ->get();

        $repositoryResults = $document->repositorySimilarityResults()
            ->with(['repositoryDocument', 'matchSegments' => fn ($query) => $query->orderBy('source_position')->limit(10)])
            ->orderByDesc('similarity_percentage')
            ->orderByDesc('matched_fingerprints')
            ->limit($limit)
            ->get();

        $highest = max((float) ($results->max('similarity_percentage') ?? 0), (float) ($repositoryResults->max('similarity_percentage') ?? 0));
        $totals = $this->aggregateDocumentStats($document, $results, $repositoryResults);

        return [
            'overall_score' => $highest,
            'status' => $this->status($highest),
            'statistics' => $totals,
            'comparisons' => $results->map(fn (SimilarityResult $result): array => $this->comparisonRow($document, $result)),
            'repository_comparisons' => $repositoryResults->map(fn (RepositorySimilarityResult $result): array => $this->repositoryComparisonRow($document, $result)),
        ];
    }

    /** @return array{total_checks:int, average_similarity:float, highest_similarity:float, lowest_similarity:float} */
    public function dashboardSummary(User $user): array
    {
        $documentIds = $user->documents()->pluck('id');
        $scores = SimilarityResult::query()
            ->whereIn('source_document_id', $documentIds)
            ->pluck('similarity_percentage')
            ->map(fn ($score): float => (float) $score);
        $repositoryScores = RepositorySimilarityResult::query()
            ->whereIn('source_document_id', $documentIds)
            ->pluck('similarity_percentage')
            ->map(fn ($score): float => (float) $score);
        $allScores = $scores->concat($repositoryScores);

        return [
            'total_checks' => $user->documents()->whereHas('fingerprints')->count(),
            'average_similarity' => round((float) $allScores->avg(), 2),
            'highest_similarity' => round((float) $allScores->max(), 2),
            'lowest_similarity' => round((float) $allScores->min(), 2),
        ];
    }

    /** @param Collection<int, SimilarityResult> $results */
    private function aggregateDocumentStats(Document $document, Collection $results, Collection $repositoryResults): array
    {
        $topResult = $results->concat($repositoryResults)->sortByDesc('similarity_percentage')->first();

        return [
            'total_fingerprints' => $document->fingerprints()->count(),
            'matched_fingerprints' => (int) ($topResult?->matched_fingerprints ?? 0),
            'similarity_percentage' => (float) ($topResult?->similarity_percentage ?? 0),
            'compared_documents' => $results->count() + $repositoryResults->count(),
        ];
    }

    /** @return array<string, mixed> */
    private function repositoryComparisonRow(Document $document, RepositorySimilarityResult $result): array
    {
        return [
            'result' => $result,
            'document' => $result->repositoryDocument,
            'source' => 'Repository Akademik',
            'status' => $this->status((float) $result->similarity_percentage),
            'statistics' => [
                'total_fingerprints' => $result->source_fingerprints,
                'matched_fingerprints' => $result->matched_fingerprints,
                'similarity_percentage' => (float) $result->similarity_percentage,
            ],
            'matching_segments' => $result->matchSegments->map(fn ($segment): array => [
                'hash' => (int) $segment->hash,
                'source_position' => (int) $segment->source_position,
                'compared_position' => (int) $segment->repository_position,
                'source_gram' => $segment->source_gram,
                'compared_gram' => $segment->repository_gram,
                'source_excerpt' => $segment->source_excerpt,
                'compared_excerpt' => $segment->repository_excerpt,
            ]),
        ];
    }

    /** @return array<string, mixed> */
    private function comparisonRow(Document $document, SimilarityResult $result): array
    {
        return [
            'result' => $result,
            'document' => $result->comparedDocument,
            'status' => $this->status((float) $result->similarity_percentage),
            'statistics' => [
                'total_fingerprints' => $result->source_fingerprints,
                'matched_fingerprints' => $result->matched_fingerprints,
                'similarity_percentage' => (float) $result->similarity_percentage,
            ],
            'matching_segments' => $this->matchingSegments($document, $result->comparedDocument),
        ];
    }

    /** @return Collection<int, array{hash:int, source_position:int, compared_position:int, source_gram:?string, compared_gram:?string}> */
    private function matchingSegments(Document $sourceDocument, Document $comparedDocument): Collection
    {
        $sourceFingerprints = $sourceDocument->fingerprints()
            ->select(['hash', 'position', 'gram'])
            ->get()
            ->keyBy('hash');

        return $comparedDocument->fingerprints()
            ->select(['hash', 'position', 'gram'])
            ->whereIn('hash', $sourceFingerprints->keys())
            ->limit(10)
            ->get()
            ->map(function ($comparedFingerprint) use ($sourceFingerprints): array {
                $sourceFingerprint = $sourceFingerprints->get($comparedFingerprint->hash);

                return [
                    'hash' => (int) $comparedFingerprint->hash,
                    'source_position' => (int) $sourceFingerprint?->position,
                    'compared_position' => (int) $comparedFingerprint->position,
                    'source_gram' => $sourceFingerprint?->gram,
                    'compared_gram' => $comparedFingerprint->gram,
                ];
            });
    }

}
