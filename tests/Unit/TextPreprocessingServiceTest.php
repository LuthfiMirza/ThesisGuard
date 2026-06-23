<?php

namespace Tests\Unit;

use App\Services\TextPreprocessingService;
use PHPUnit\Framework\TestCase;

class TextPreprocessingServiceTest extends TestCase
{
    public function test_it_normalizes_case_punctuation_and_whitespace(): void
    {
        $service = new TextPreprocessingService;

        $this->assertSame(
            'algoritma winnowing 2026 siap diuji',
            $service->normalize("Algoritma, WINNOWING!! 2026\nsiap\t diuji.")
        );
    }

    public function test_it_compacts_normalized_text_for_k_gram_generation(): void
    {
        $service = new TextPreprocessingService;

        $this->assertSame('sistemantiplagiasi', $service->compact('Sistem Anti-Plagiasi'));
    }
}
