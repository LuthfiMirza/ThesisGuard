<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;
use ZipArchive;

class TextExtractionService
{
    public function extract(Document $document): string
    {
        $path = Storage::disk($document->storage_disk)->path($document->storage_path);

        return $this->extractPath($path, $document->extension);
    }

    public function extractPath(string $path, string $extension): string
    {
        if (! is_file($path)) {
            Log::warning('File dokumen tidak ditemukan untuk ekstraksi teks.', ['path' => $path]);

            return '';
        }

        try {
            return match (strtolower($extension)) {
                'docx' => $this->extractDocx($path),
                'pdf' => $this->extractPdf($path),
                default => $this->unsupported($path, $extension),
            };
        } catch (Throwable $exception) {
            Log::warning('Ekstraksi teks dokumen gagal.', [
                'path' => $path,
                'extension' => $extension,
                'error' => $exception->getMessage(),
            ]);

            return '';
        }
    }

    private function extractDocx(string $path): string
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            Log::warning('File DOCX tidak dapat dibuka atau terproteksi.', ['path' => $path]);

            return '';
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            Log::warning('Konten utama DOCX tidak ditemukan.', ['path' => $path]);

            return '';
        }

        $xml = preg_replace('/<w:(tab|br)\b[^>]*\/>/i', ' ', $xml) ?? $xml;
        $xml = preg_replace('/<\/w:p>/i', "\n", $xml) ?? $xml;

        return trim(html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8'));
    }

    private function extractPdf(string $path): string
    {
        $external = $this->extractPdfWithPdftotext($path);

        if ($external !== '') {
            return $external;
        }

        $raw = file_get_contents($path);

        if ($raw === false) {
            Log::warning('File PDF tidak dapat dibaca.', ['path' => $path]);

            return '';
        }

        preg_match_all('/stream\R(.*?)\Rendstream/s', $raw, $streams);
        $text = '';

        foreach ($streams[1] as $stream) {
            $decoded = @gzuncompress(trim($stream));
            $content = $decoded === false ? $stream : $decoded;
            $text .= ' '.$this->extractPdfTextOperators($content);
        }

        return trim($text);
    }

    private function extractPdfWithPdftotext(string $path): string
    {
        $binary = trim((string) shell_exec('command -v pdftotext 2>/dev/null'));

        if ($binary === '') {
            return '';
        }

        $command = escapeshellcmd($binary).' -layout '.escapeshellarg($path).' -';
        $output = shell_exec($command.' 2>/dev/null');

        return trim((string) $output);
    }

    private function extractPdfTextOperators(string $content): string
    {
        preg_match_all('/\((?:\\.|[^\\)])*\)\s*Tj|\[(.*?)\]\s*TJ/s', $content, $matches);
        $parts = [];

        foreach ($matches[0] as $match) {
            preg_match_all('/\((?:\\.|[^\\)])*\)/s', $match, $strings);

            foreach ($strings[0] as $pdfString) {
                $parts[] = $this->decodePdfString(substr($pdfString, 1, -1));
            }
        }

        return implode(' ', $parts);
    }

    private function decodePdfString(string $value): string
    {
        return preg_replace_callback('/\\([nrtbf()\\]|[0-7]{1,3})/s', function (array $match): string {
            return match ($match[1]) {
                'n', 'r', 't' => ' ',
                'b', 'f' => '',
                '(', ')', '\\' => $match[1],
                default => chr(octdec($match[1])),
            };
        }, $value) ?? $value;
    }

    private function unsupported(string $path, string $extension): string
    {
        Log::warning('Format dokumen belum didukung untuk ekstraksi teks.', [
            'path' => $path,
            'extension' => $extension,
        ]);

        return '';
    }
}
