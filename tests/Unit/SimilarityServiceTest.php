<?php

namespace Tests\Unit;

use App\Services\SimilarityService;
use PHPUnit\Framework\TestCase;

class SimilarityServiceTest extends TestCase
{
    public function test_it_calculates_jaccard_similarity_percentage_from_fingerprints(): void
    {
        $service = new SimilarityService;

        $result = $service->calculate([10, 20, 30, 30], [20, 30, 40]);

        $this->assertSame(50.0, $result['percentage']);
        $this->assertSame(2, $result['matched']);
        $this->assertSame(3, $result['source']);
        $this->assertSame(3, $result['compared']);
        $this->assertSame(4, $result['union']);
    }
}
