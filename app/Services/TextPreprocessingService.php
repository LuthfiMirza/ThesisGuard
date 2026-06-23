<?php

namespace App\Services;

class TextPreprocessingService
{
    public function normalize(string $text): string
    {
        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = $transliterated === false ? $text : $transliterated;
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    public function compact(string $text): string
    {
        return preg_replace('/\s+/u', '', $this->normalize($text)) ?? '';
    }
}
