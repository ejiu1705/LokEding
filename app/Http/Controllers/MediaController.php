<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use App\Services\MediaStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * [Tambahan di Luar Modul]
 * Penyajian berkas media aman untuk lingkungan lokal & Vercel Serverless.
 * Mendukung penyimpanan lokal, Supabase Storage / Vercel Private Blob,
 * proteksi path traversal, kontrol privasi sertifikat belum disetujui,
 * mode pratinjau inline anti-hijack (?preview=1) dan unduh eksplisit (?download=1),
 * serta fallback PDF dinamis untuk data contoh seeder.
 */
class MediaController extends Controller
{
    public function show(Request $request, string $path, MediaStorageService $media): Response|BinaryFileResponse|StreamedResponse
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        // Anti path traversal & batasi hanya folder unggahan sah
        if (
            str_contains($cleanPath, '..')
            || str_contains($cleanPath, "\0")
            || ! preg_match('#^(sertifikat|portofolio|foto-profil|foto-dosen)/[A-Za-z0-9._\-]+$#', $cleanPath)
        ) {
            abort(404);
        }

        // Kontrol privasi sertifikat: dokumen berstatus menunggu/ditolak tidak boleh diakses publik
        $sertifikat = null;
        $isPrivateCert = false;
        if (str_starts_with($cleanPath, 'sertifikat/')) {
            $sertifikat = Sertifikat::with(['mahasiswa.user'])
                ->where('file_path', $cleanPath)
                ->first();

            if ($sertifikat && $sertifikat->status_verifikasi !== Sertifikat::STATUS_DISETUJUI) {
                $isPrivateCert = true;
                $user = Auth::user();
                $bolehLihat = $user !== null && (
                    $user->hasRole('admin')
                    || ($user->hasRole('mahasiswa') && $sertifikat->mahasiswa->user_id === $user->id)
                    || ($user->hasRole('dosen') && ($dosenId = $user->dosen()->value('id')) !== null && $sertifikat->mahasiswa->dosen_id === $dosenId)
                );

                if (! $bolehLihat) {
                    abort(403, 'Dokumen sertifikat yang belum disetujui hanya dapat diakses oleh pemilik, dosen pembimbing, atau BAAK.');
                }
            }
        }

        $cacheHeader = $isPrivateCert ? 'private, no-store' : 'public, max-age=86400';
        $isDownload = $request->boolean('download');
        $isPreviewStream = $request->boolean('preview') && ! $isDownload;
        $safeFilename = basename($cleanPath);
        $dispositionHeader = ($isDownload ? 'attachment' : 'inline').'; filename="'.$safeFilename.'"';
        $mediaCsp = "default-src 'none'; sandbox";

        if (Storage::disk('public')->exists($cleanPath)) {
            $mime = Storage::disk('public')->mimeType($cleanPath) ?: 'application/octet-stream';
            $contentType = $isPreviewStream ? 'application/octet-stream' : $mime;

            return response(Storage::disk('public')->get($cleanPath), 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => $dispositionHeader,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => $mediaCsp,
                'Cache-Control' => $cacheHeader,
            ]);
        }

        // Ambil berkas permanen dari Cloud Storage (Supabase Storage atau Vercel Private Blob)
        $remote = $media->fetchFromCloud($cleanPath);
        if ($remote !== null) {
            $contentType = $isPreviewStream ? 'application/octet-stream' : $remote['mime'];

            return response($remote['body'], 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => $dispositionHeader,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => $mediaCsp,
                'Cache-Control' => $cacheHeader,
            ]);
        }

        // Fallback khusus Vercel: jika file contoh seeder belum ada di /tmp/storage,
        // bangun PDF pratinjau langsung dari metadata database Supabase.
        if (str_starts_with($cleanPath, 'sertifikat/sample-') && str_ends_with($cleanPath, '.pdf') && $sertifikat) {
            $pdf = $this->renderFallbackPdf(
                $sertifikat->judul,
                $sertifikat->mahasiswa->user->name,
                $sertifikat->mahasiswa->nim,
                (int) ($sertifikat->mahasiswa->angkatan ?? 2025),
                $sertifikat->penyelenggara,
                $sertifikat->nomor_sertifikat,
                $sertifikat->tanggal_terbit?->format('Y-m-d') ?? '-'
            );

            return response($pdf, 200, [
                'Content-Type' => $isPreviewStream ? 'application/octet-stream' : 'application/pdf',
                'Content-Disposition' => $dispositionHeader,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => $mediaCsp,
                'Cache-Control' => $cacheHeader,
            ]);
        }

        abort(404);
    }

    private function renderFallbackPdf(
        string $judul,
        string $namaMahasiswa,
        string $nim,
        int $angkatan,
        string $penyelenggara,
        string $nomor,
        string $tanggalTerbit
    ): string {
        $clean = static fn (string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? '');

        $lines = [
            '0.043 0.075 0.149 rg 0 500 595 95 re f',
            '0.357 0.576 0.643 rg 0 494 595 6 re f',
            '0.816 0.922 0.886 rg 40 60 515 410 re f',
            '0.169 0.286 0.388 RG 2 w 40 60 515 410 re S',
            'BT /F2 18 Tf 1 1 1 rg 50 555 Td (INSTITUT TEKNOLOGI BANGKALAN - LOKEDING) Tj ET',
            'BT /F1 11 Tf 0.816 0.922 0.886 rg 50 530 Td (ARSIP DOKUMEN SERTIFIKAT MAHASISWA TERVERIFIKASI) Tj ET',
            'BT /F2 15 Tf 0.043 0.075 0.149 rg 65 425 Td (DIBERIKAN KEPADA:) Tj ET',
            'BT /F2 20 Tf 0.169 0.286 0.388 rg 65 392 Td ('.$clean($namaMahasiswa).') Tj ET',
            'BT /F1 12 Tf 0.26 0.34 0.41 rg 65 368 Td (NIM: '.$clean($nim).' | Angkatan '.$angkatan.') Tj ET',
            'BT /F2 13 Tf 0.043 0.075 0.149 rg 65 322 Td (ATAS PENCAPAIAN / PARTISIPASI:) Tj ET',
            'BT /F2 14 Tf 0.169 0.286 0.388 rg 65 296 Td ('.$clean(substr($judul, 0, 62)).') Tj ET',
            'BT /F1 12 Tf 0.26 0.34 0.41 rg 65 256 Td (Penyelenggara: '.$clean(substr($penyelenggara, 0, 58)).') Tj ET',
            'BT /F1 11 Tf 0.26 0.34 0.41 rg 65 228 Td (Nomor Sertifikat: '.$clean($nomor).') Tj ET',
            'BT /F1 11 Tf 0.26 0.34 0.41 rg 65 206 Td (Tanggal Terbit  : '.$clean($tanggalTerbit).') Tj ET',
            'BT /F1 9 Tf 0.26 0.34 0.41 rg 65 95 Td (Dokumen pratinjau resmi LokEding - Institut Teknologi Bangkalan, Madura, Jawa Timur.) Tj ET',
        ];

        $stream = implode("\n", $lines);
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 595] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n",
            "6 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
