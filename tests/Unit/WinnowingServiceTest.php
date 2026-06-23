<?php

namespace Tests\Unit;

use App\Services\WinnowingService;
use PHPUnit\Framework\TestCase;

class WinnowingServiceTest extends TestCase
{
    public function test_it_generates_rolling_hashes_for_each_k_gram(): void
    {
        $service = new WinnowingService(kGram: 3, windowSize: 2, base: 101, modulus: 1000000007);

        $hashes = $service->rollingHashes('abcde', 3);

        $this->assertCount(3, $hashes);
        $this->assertSame('abc', $hashes[0]['gram']);
        $this->assertSame(0, $hashes[0]['position']);
        $this->assertSame(((ord('a') * 101 + ord('b')) * 101 + ord('c')) % 1000000007, $hashes[0]['hash']);
    }

    public function test_it_selects_rightmost_minimum_hash_per_window_as_fingerprint(): void
    {
        $service = new WinnowingService(kGram: 1, windowSize: 3, base: 101, modulus: 1000000007);

        $fingerprints = $service->fingerprints('dcba');

        $this->assertSame([
            ['hash' => ord('b'), 'position' => 2, 'gram' => 'b'],
            ['hash' => ord('a'), 'position' => 3, 'gram' => 'a'],
        ], $fingerprints);
    }
}
