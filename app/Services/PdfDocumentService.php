<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PdfDocumentService
{
    public function __construct(
        private readonly MediaStorageService $media,
    ) {}

    public function renderView(
        string $view,
        array $data,
        string $paper = 'a4',
        string $orientation = 'portrait',
        ?string $footerLeft = null,
    ): string {
        $tempDir = $this->writableTempDir();

        $options = new Options;
        $options->set('tempDir', $tempDir);
        $options->set('fontCache', $tempDir);
        $options->set('chroot', [base_path(), $tempDir]);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('isFontSubsettingEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->loadHtml(view($view, $data)->render(), 'UTF-8');
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $y = $canvas->get_height() - 24;

        if ($footerLeft !== null && $footerLeft !== '') {
            $canvas->page_text(36, $y, $footerLeft, $font, 7.5, [0.35, 0.44, 0.50]);
        }

        $pageLabel = 'Halaman {PAGE_NUM} dari {PAGE_COUNT}';
        $canvas->page_text($canvas->get_width() - 108, $y, $pageLabel, $font, 7.5, [0.35, 0.44, 0.50]);

        return $dompdf->output();
    }

    public function toResponse(
        string $pdfBytes,
        string $filename,
        bool $download = false,
        bool $previewStream = false,
    ): Response {
        $safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '-', $filename) ?: 'dokumen-lokeding.pdf';
        if (! str_ends_with(strtolower($safeFilename), '.pdf')) {
            $safeFilename .= '.pdf';
        }

        $disposition = $download ? 'attachment' : 'inline';
        $contentType = (! $download && $previewStream) ? 'application/octet-stream' : 'application/pdf';

        return response($pdfBytes, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => $disposition.'; filename="'.$safeFilename.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function imageDataUri(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        $bytes = null;
        $mime = null;

        if (Storage::disk('public')->exists($cleanPath)) {
            $bytes = Storage::disk('public')->get($cleanPath);
            $mime = Storage::disk('public')->mimeType($cleanPath) ?: null;
        } elseif ($this->media->isCloudEnabled()) {
            $remote = $this->media->fetchFromCloud($cleanPath);
            if ($remote !== null) {
                $bytes = $remote['body'];
                $mime = $remote['mime'];
            }
        }

        if (! is_string($bytes) || $bytes === '') {
            return null;
        }

        if ($mime === null) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($bytes) ?: 'image/png';
        }

        $mime = strtolower(trim(explode(';', $mime)[0]));

        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $img = @imagecreatefromstring($bytes);
            if ($img !== false) {
                $origW = imagesx($img);
                $origH = imagesy($img);
                $maxDim = 320;
                $targetImg = $img;

                if ($origW > $maxDim || $origH > $maxDim) {
                    $scale = min($maxDim / max(1, $origW), $maxDim / max(1, $origH));
                    $newW = max(1, (int) round($origW * $scale));
                    $newH = max(1, (int) round($origH * $scale));
                    $resized = imagecreatetruecolor($newW, $newH);
                    if ($resized !== false) {
                        $white = imagecolorallocate($resized, 255, 255, 255);
                        imagefill($resized, 0, 0, $white);
                        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                        $targetImg = $resized;
                    }
                }

                ob_start();
                imagejpeg($targetImg, null, 88);
                $optimized = ob_get_clean();
                if ($targetImg !== $img) {
                    imagedestroy($targetImg);
                }
                imagedestroy($img);

                if (is_string($optimized) && $optimized !== '') {
                    return 'data:image/jpeg;base64,'.base64_encode($optimized);
                }
            }
        }

        if (! in_array($mime, ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'], true)) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }

    private function writableTempDir(): string
    {
        $localCache = storage_path('framework/cache');
        $dir = is_writable($localCache)
            ? $localCache.DIRECTORY_SEPARATOR.'dompdf'
            : rtrim(sys_get_temp_dir(), '/\\').DIRECTORY_SEPARATOR.'lokeding-dompdf';

        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return $dir;
    }
}
