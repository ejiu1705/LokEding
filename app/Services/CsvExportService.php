<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportService
{
    public function sanitizeCell(mixed $value): string
    {
        $str = trim(preg_replace('/[\r\n]+/', ' ', (string) $value) ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }

    public function formatPhone(?string $phone): string
    {
        $clean = trim((string) $phone);
        if ($clean === '') {
            return '-';
        }

        $digits = preg_replace('/\D+/', '', $clean) ?? '';
        if (strlen($digits) >= 10 && strlen($digits) <= 13 && str_starts_with($digits, '0')) {
            return substr($digits, 0, 4).'-'.substr($digits, 4, 4).'-'.substr($digits, 8);
        }

        return $this->sanitizeCell($clean);
    }

    /**
     * @param  array<int, array<int, string>>  $metaRows
     * @param  array<int, string>  $headers
     * @param  iterable<int, array<int, mixed>>  $dataRows
     * @param  array<int, mixed>|null  $footerRow
     */
    public function download(
        string $filename,
        array $metaRows,
        array $headers,
        iterable $dataRows,
        ?array $footerRow = null,
    ): StreamedResponse {
        $safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '-', $filename) ?: 'ekspor-lokeding.csv';
        if (! str_ends_with(strtolower($safeFilename), '.csv')) {
            $safeFilename .= '.csv';
        }

        return response()->streamDownload(function () use ($metaRows, $headers, $dataRows, $footerRow): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");

            foreach ($metaRows as $metaRow) {
                $this->writeRow($out, array_map(fn ($cell) => $this->sanitizeCell($cell), $metaRow));
            }

            if (! empty($metaRows)) {
                $this->writeRow($out, ['']);
            }

            $this->writeRow($out, array_map(fn ($h) => $this->sanitizeCell($h), $headers));

            foreach ($dataRows as $row) {
                $this->writeRow($out, array_map(fn ($cell) => $this->sanitizeCell($cell), $row));
            }

            if ($footerRow !== null) {
                $this->writeRow($out, array_map(fn ($cell) => $this->sanitizeCell($cell), $footerRow));
            }

            fclose($out);
        }, $safeFilename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * @param  resource  $handle
     * @param  array<int, string>  $fields
     */
    private function writeRow($handle, array $fields): void
    {
        $escaped = array_map(static function (string $field): string {
            if (str_contains($field, ';') || str_contains($field, '"') || str_contains($field, "\n") || str_contains($field, "\r")) {
                return '"'.str_replace('"', '""', $field).'"';
            }

            return $field;
        }, $fields);

        fwrite($handle, implode(';', $escaped)."\r\n");
    }
}
