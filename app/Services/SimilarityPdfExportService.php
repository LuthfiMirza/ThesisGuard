<?php

namespace App\Services;

use App\Models\Document;
use Symfony\Component\HttpFoundation\Response;

class SimilarityPdfExportService
{
    /** @param array<string, mixed> $report */
    public function download(Document $document, array $report): Response
    {
        $lines = [
            'SAIS Similarity Report',
            'Dokumen: '.$document->title,
            'File: '.$document->original_filename,
            'Similarity: '.number_format($report['overall_score'], 2).'%',
            'Status: '.$report['status']['label'],
            'Total Fingerprint: '.$report['statistics']['total_fingerprints'],
            'Fingerprint Cocok: '.$report['statistics']['matched_fingerprints'],
            'Dokumen Pembanding: '.$report['statistics']['compared_documents'],
            '',
            'Top Repository Matches:',
        ];

        foreach ($report['repository_comparisons']->take(10) as $comparison) {
            $lines[] = '- '.$comparison['document']->title.' | '.number_format($comparison['statistics']['similarity_percentage'], 2).'% | '.$comparison['statistics']['matched_fingerprints'].' fingerprint cocok';

            foreach ($comparison['matching_segments']->take(3) as $segment) {
                $lines[] = '  Posisi '.$segment['source_position'].' vs '.$segment['compared_position'].': '.$segment['source_gram'];
            }
        }

        $filename = 'similarity-report-'.$document->id.'.pdf';

        return response($this->makePdf($lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /** @param array<int, string> $lines */
    private function makePdf(array $lines): string
    {
        $content = "BT\n/F1 11 Tf\n50 790 Td\n14 TL\n";

        foreach ($lines as $line) {
            $content .= '('.$this->escapePdfText(mb_substr($line, 0, 110)).") Tj\nT*\n";
        }

        $content .= "ET";
        $objects = [
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj',
            '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            '5 0 obj << /Length '.strlen($content).' >> stream' . "\n".$content."\nendstream endobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object."\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        for ($index = 1; $index <= count($objects); $index++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$index]);
        }

        return $pdf."trailer << /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    private function escapePdfText(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text);
    }
}
