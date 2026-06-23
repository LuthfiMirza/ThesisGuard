<?php

namespace App\Services;

use App\Models\Document;

class FingerprintService
{
    public function __construct(
        private readonly TextPreprocessingService $preprocessing,
        private readonly WinnowingService $winnowing,
    ) {}

    public function generateAndStore(Document $document): void
    {
        $normalizedText = $this->preprocessing->compact((string) $document->content);
        $fingerprints = $this->winnowing->fingerprints($normalizedText);
        $kGram = (int) config('winnowing.k_gram');
        $windowSize = (int) config('winnowing.window_size');

        $document->fingerprints()->delete();

        foreach (array_chunk($fingerprints, 500) as $chunk) {
            $document->fingerprints()->createMany(array_map(fn (array $fingerprint): array => [
                'hash' => $fingerprint['hash'],
                'position' => $fingerprint['position'],
                'k_gram' => $kGram,
                'window_size' => $windowSize,
                'gram' => $fingerprint['gram'],
            ], $chunk));
        }
    }
}
