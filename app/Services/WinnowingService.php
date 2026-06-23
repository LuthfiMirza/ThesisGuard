<?php

namespace App\Services;

use InvalidArgumentException;

class WinnowingService
{
    public function __construct(
        private readonly ?int $kGram = null,
        private readonly ?int $windowSize = null,
        private readonly ?int $base = null,
        private readonly ?int $modulus = null,
    ) {}

    /** @return array<int, array{hash:int, position:int, gram:string}> */
    public function fingerprints(string $normalizedText): array
    {
        $kGram = $this->parameter('k_gram', $this->kGram);
        $windowSize = $this->parameter('window_size', $this->windowSize);
        $hashes = $this->rollingHashes($normalizedText, $kGram);

        if (count($hashes) === 0) {
            return [];
        }

        $windowSize = min($windowSize, count($hashes));
        $fingerprints = [];
        $lastPosition = null;

        for ($start = 0; $start <= count($hashes) - $windowSize; $start++) {
            $window = array_slice($hashes, $start, $windowSize);
            $selected = $this->rightmostMinimum($window);

            if ($selected['position'] !== $lastPosition) {
                $fingerprints[] = $selected;
                $lastPosition = $selected['position'];
            }
        }

        return $fingerprints;
    }

    /** @return array<int, array{hash:int, position:int, gram:string}> */
    public function rollingHashes(string $text, ?int $kGram = null): array
    {
        $kGram = $this->parameter('k_gram', $kGram ?? $this->kGram);
        $base = $this->parameter('hash_base', $this->base);
        $modulus = $this->parameter('hash_modulus', $this->modulus);
        $length = strlen($text);

        if ($length < $kGram) {
            return [];
        }

        $highestBase = 1;

        for ($index = 1; $index < $kGram; $index++) {
            $highestBase = ($highestBase * $base) % $modulus;
        }

        $hashes = [];

        $hash = 0;

        for ($index = 0; $index < $kGram; $index++) {
            $hash = (($hash * $base) + ord($text[$index])) % $modulus;
        }

        $hashes[] = [
            'hash' => $hash,
            'position' => 0,
            'gram' => substr($text, 0, $kGram),
        ];

        for ($position = 1; $position <= $length - $kGram; $position++) {
            $removed = (ord($text[$position - 1]) * $highestBase) % $modulus;
            $hash = (($hash - $removed + $modulus) * $base + ord($text[$position + $kGram - 1])) % $modulus;

            $hashes[] = [
                'hash' => $hash,
                'position' => $position,
                'gram' => substr($text, $position, $kGram),
            ];
        }

        return $hashes;
    }

    /** @param array<int, array{hash:int, position:int, gram:string}> $window */
    private function rightmostMinimum(array $window): array
    {
        $minimum = $window[0];

        foreach ($window as $candidate) {
            if ($candidate['hash'] <= $minimum['hash']) {
                $minimum = $candidate;
            }
        }

        return $minimum;
    }

    private function parameter(string $key, ?int $override): int
    {
        $value = $override ?? (int) config('winnowing.'.$key);

        if ($value < 1) {
            throw new InvalidArgumentException("Parameter {$key} harus lebih besar dari nol.");
        }

        return $value;
    }
}
