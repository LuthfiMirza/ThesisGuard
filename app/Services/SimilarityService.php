<?php

namespace App\Services;

use App\Models\Document;
use App\Models\RepositoryDocument;
use App\Models\RepositorySimilarityResult;
use App\Models\SimilarityResult;

class SimilarityService
{
    /** @return array{percentage:float, matched:int, source:int, compared:int, union:int} */
    public function calculate(iterable $sourceHashes, iterable $comparedHashes): array
    {
        $source = array_values(array_unique(array_map('intval', is_array($sourceHashes) ? $sourceHashes : iterator_to_array($sourceHashes))));
        $compared = array_values(array_unique(array_map('intval', is_array($comparedHashes) ? $comparedHashes : iterator_to_array($comparedHashes))));
        $intersection = array_intersect($source, $compared);
        $union = array_unique(array_merge($source, $compared));
        $unionCount = count($union);
        $matched = count($intersection);

        return [
            'percentage' => $unionCount === 0 ? 0.0 : round(($matched / $unionCount) * 100, 2),
            'matched' => $matched,
            'source' => count($source),
            'compared' => count($compared),
            'union' => $unionCount,
        ];
    }

    public function compareAgainstRepository(Document $sourceDocument): void
    {
        $sourceHashes = $sourceDocument->fingerprints()->pluck('hash')->all();
        $kGram = (int) config('winnowing.k_gram');
        $windowSize = (int) config('winnowing.window_size');

        SimilarityResult::query()
            ->where('source_document_id', $sourceDocument->id)
            ->delete();

        Document::query()
            ->whereKeyNot($sourceDocument->id)
            ->whereHas('fingerprints')
            ->with('fingerprints:id,document_id,hash')
            ->chunkById(100, function ($documents) use ($sourceDocument, $sourceHashes, $kGram, $windowSize): void {
                foreach ($documents as $comparedDocument) {
                    $result = $this->calculate($sourceHashes, $comparedDocument->fingerprints->pluck('hash')->all());

                    SimilarityResult::create([
                        'source_document_id' => $sourceDocument->id,
                        'compared_document_id' => $comparedDocument->id,
                        'similarity_percentage' => $result['percentage'],
                        'matched_fingerprints' => $result['matched'],
                        'source_fingerprints' => $result['source'],
                        'compared_fingerprints' => $result['compared'],
                        'union_fingerprints' => $result['union'],
                        'k_gram' => $kGram,
                        'window_size' => $windowSize,
                    ]);
                }
            });

        $this->compareAgainstAcademicRepository($sourceDocument, $sourceHashes, $kGram, $windowSize);
    }

    /** @param array<int, int|string> $sourceHashes */
    private function compareAgainstAcademicRepository(Document $sourceDocument, array $sourceHashes, int $kGram, int $windowSize): void
    {
        RepositorySimilarityResult::query()
            ->where('source_document_id', $sourceDocument->id)
            ->delete();

        RepositoryDocument::query()
            ->whereHas('fingerprints')
            ->with('fingerprints:id,repository_document_id,hash')
            ->chunkById(100, function ($repositoryDocuments) use ($sourceDocument, $sourceHashes, $kGram, $windowSize): void {
                foreach ($repositoryDocuments as $repositoryDocument) {
                    $result = $this->calculate($sourceHashes, $repositoryDocument->fingerprints->pluck('hash')->all());

                    $similarityResult = RepositorySimilarityResult::create([
                        'source_document_id' => $sourceDocument->id,
                        'repository_document_id' => $repositoryDocument->id,
                        'similarity_percentage' => $result['percentage'],
                        'matched_fingerprints' => $result['matched'],
                        'source_fingerprints' => $result['source'],
                        'repository_fingerprints' => $result['compared'],
                        'union_fingerprints' => $result['union'],
                        'k_gram' => $kGram,
                        'window_size' => $windowSize,
                    ]);

                    $this->storeRepositoryMatchSegments($similarityResult, $sourceDocument, $repositoryDocument);
                }
            });
    }

    private function storeRepositoryMatchSegments(RepositorySimilarityResult $similarityResult, Document $sourceDocument, RepositoryDocument $repositoryDocument): void
    {
        $sourceFingerprints = $sourceDocument->fingerprints()
            ->select(['hash', 'position', 'gram'])
            ->get()
            ->keyBy('hash');

        $repositoryFingerprints = $repositoryDocument->fingerprints()
            ->select(['hash', 'position', 'gram'])
            ->whereIn('hash', $sourceFingerprints->keys())
            ->orderBy('position')
            ->limit(250)
            ->get();

        foreach (array_chunk($repositoryFingerprints->all(), 100) as $chunk) {
            $similarityResult->matchSegments()->createMany(array_map(function ($repositoryFingerprint) use ($sourceFingerprints, $sourceDocument, $repositoryDocument): array {
                $sourceFingerprint = $sourceFingerprints->get($repositoryFingerprint->hash);

                return [
                    'hash' => $repositoryFingerprint->hash,
                    'source_position' => $sourceFingerprint->position,
                    'repository_position' => $repositoryFingerprint->position,
                    'source_gram' => $sourceFingerprint->gram,
                    'repository_gram' => $repositoryFingerprint->gram,
                    'source_excerpt' => $this->excerpt((string) $sourceDocument->content, (int) $sourceFingerprint->position),
                    'repository_excerpt' => $this->excerpt((string) $repositoryDocument->content, (int) $repositoryFingerprint->position),
                ];
            }, $chunk));
        }
    }

    private function excerpt(string $content, int $position, int $radius = 90): string
    {
        $content = preg_replace('/\s+/u', ' ', trim($content)) ?? trim($content);
        $start = max(0, $position - $radius);

        return trim(mb_substr($content, $start, ($radius * 2) + (int) config('winnowing.k_gram')));
    }
}
