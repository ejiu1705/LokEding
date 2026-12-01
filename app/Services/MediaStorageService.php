<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * [Tambahan di Luar Modul]
 * Layanan penyimpanan berkas media terpadu:
 * - Lokal (Laragon/PHPUnit): menyimpan ke Storage::disk('public').
 * - Produksi Vercel + Supabase: menyimpan permanen ke Supabase Storage REST API
 *   (mendukung sb_secret_* maupun legacy service_role JWT, tanpa ketergantungan AWS SDK berat).
 */
class MediaStorageService
{
    public const ALLOWED_FOLDERS = ['sertifikat', 'portofolio', 'foto-profil', 'foto-dosen'];

    public function isSupabaseEnabled(): bool
    {
        return $this->baseUrl() !== ''
            && $this->secretKey() !== ''
            && $this->bucket() !== '';
    }

    public function store(UploadedFile $file, string $folder): string
    {
        if (! in_array($folder, self::ALLOWED_FOLDERS, true)) {
            throw new RuntimeException('Folder penyimpanan media tidak diizinkan.');
        }

        if (! $this->isSupabaseEnabled()) {
            $stored = $file->store($folder, 'public');
            if ($stored === false) {
                throw new RuntimeException('Gagal menyimpan berkas ke penyimpanan lokal.');
            }

            return $stored;
        }

        // Nama acak kriptografis (OWASP Upload Security — tidak pernah memakai nama asli file pengguna)
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'bin';
        $relativePath = $folder.'/'.Str::random(40).'.'.$ext;

        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Gagal membaca berkas yang diunggah.');
        }

        $endpoint = sprintf(
            '%s/storage/v1/object/%s/%s',
            $this->baseUrl(),
            rawurlencode($this->bucket()),
            $this->encodePath($relativePath)
        );

        $response = Http::timeout(25)
            ->withHeaders(array_merge($this->authHeaders(), [
                'x-upsert' => 'true',
                'cache-control' => '3600',
            ]))
            ->withBody($contents, $mime)
            ->post($endpoint);

        if (! $response->successful()) {
            Log::error('Supabase Storage upload failed', [
                'status' => $response->status(),
                'path' => $relativePath,
                'body' => Str::limit($response->body(), 300),
            ]);
            throw new RuntimeException('Gagal mengunggah berkas ke Supabase Storage (HTTP '.$response->status().').');
        }

        return $relativePath;
    }

    /**
     * Mengambil konten berkas dari Supabase Storage (mendukung bucket privat maupun publik).
     *
     * @return array{body: string, mime: string}|null
     */
    public function fetchFromSupabase(string $cleanPath): ?array
    {
        if (! $this->isSupabaseEnabled()) {
            return null;
        }

        $endpoint = sprintf(
            '%s/storage/v1/object/%s/%s',
            $this->baseUrl(),
            rawurlencode($this->bucket()),
            $this->encodePath($cleanPath)
        );

        try {
            $response = Http::timeout(20)
                ->withHeaders($this->authHeaders())
                ->get($endpoint);

            if (! $response->successful()) {
                return null;
            }

            return [
                'body' => $response->body(),
                'mime' => $response->header('Content-Type') ?: 'application/octet-stream',
            ];
        } catch (\Throwable $e) {
            Log::warning('Supabase Storage fetch exception', [
                'path' => $cleanPath,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        if ($this->isSupabaseEnabled()) {
            $endpoint = sprintf(
                '%s/storage/v1/object/%s',
                $this->baseUrl(),
                rawurlencode($this->bucket())
            );

            try {
                Http::timeout(15)
                    ->withHeaders($this->authHeaders())
                    ->delete($endpoint, [
                        'prefixes' => [$cleanPath],
                    ]);
            } catch (\Throwable $e) {
                Log::warning('Supabase Storage delete exception', [
                    'path' => $cleanPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }

    /**
     * Header autentikasi Supabase:
     * - Kunci modern `sb_secret_*`: cukup `apikey` (API gateway Supabase menyisipkan JWT internal).
     * - Kunci legacy `service_role` (JWT): menyertakan `apikey` + `Authorization: Bearer`.
     *
     * @return array<string, string>
     */
    private function authHeaders(): array
    {
        $key = $this->secretKey();
        $headers = ['apikey' => $key];

        if (! str_starts_with($key, 'sb_')) {
            $headers['Authorization'] = 'Bearer '.$key;
        }

        return $headers;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.supabase.url', ''), '/');
    }

    private function secretKey(): string
    {
        return trim((string) config('services.supabase.secret_key', ''));
    }

    private function bucket(): string
    {
        return trim((string) config('services.supabase.bucket', 'lokeding-media'));
    }

    private function encodePath(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    }
}
