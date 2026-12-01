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
 * 1. Supabase Storage REST API (jika SUPABASE_URL + SUPABASE_SECRET_KEY dikonfigurasi).
 * 2. Vercel Private Blob Storage API (otomatis aktif saat BLOB_READ_WRITE_TOKEN tersedia di Vercel).
 * 3. Lokal Storage::disk('public') untuk lingkungan Laragon & pengujian PHPUnit.
 */
class MediaStorageService
{
    public const ALLOWED_FOLDERS = ['sertifikat', 'portofolio', 'foto-profil', 'foto-dosen'];

    private const VERCEL_BLOB_API_VERSION = '13';

    public function isSupabaseEnabled(): bool
    {
        return $this->baseUrl() !== ''
            && $this->secretKey() !== ''
            && $this->bucket() !== '';
    }

    public function isVercelBlobEnabled(): bool
    {
        return $this->vercelBlobToken() !== ''
            && $this->vercelBlobStoreId() !== '';
    }

    public function isCloudEnabled(): bool
    {
        return $this->isSupabaseEnabled() || $this->isVercelBlobEnabled();
    }

    public function store(UploadedFile $file, string $folder): string
    {
        if (! in_array($folder, self::ALLOWED_FOLDERS, true)) {
            throw new RuntimeException('Folder penyimpanan media tidak diizinkan.');
        }

        if (! $this->isCloudEnabled()) {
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

        if ($this->isSupabaseEnabled()) {
            return $this->storeToSupabase($relativePath, $contents, $mime);
        }

        return $this->storeToVercelBlob($relativePath, $contents, $mime);
    }

    /**
     * Mengambil konten berkas dari cloud storage aktif (Supabase Storage atau Vercel Private Blob).
     *
     * @return array{body: string, mime: string}|null
     */
    public function fetchFromCloud(string $cleanPath): ?array
    {
        if ($this->isSupabaseEnabled()) {
            $remote = $this->fetchFromSupabase($cleanPath);
            if ($remote !== null) {
                return $remote;
            }
        }

        if ($this->isVercelBlobEnabled()) {
            return $this->fetchFromVercelBlob($cleanPath);
        }

        return null;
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

    /**
     * Mengambil konten berkas dari Vercel Private Blob Store menggunakan Bearer token server-side.
     *
     * @return array{body: string, mime: string}|null
     */
    public function fetchFromVercelBlob(string $cleanPath): ?array
    {
        if (! $this->isVercelBlobEnabled()) {
            return null;
        }

        try {
            $response = Http::timeout(20)
                ->withToken($this->vercelBlobToken())
                ->get($this->vercelBlobObjectUrl($cleanPath));

            if (! $response->successful()) {
                return null;
            }

            return [
                'body' => $response->body(),
                'mime' => $response->header('Content-Type') ?: 'application/octet-stream',
            ];
        } catch (\Throwable $e) {
            Log::warning('Vercel Blob fetch exception', [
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

        if ($this->isVercelBlobEnabled()) {
            try {
                Http::timeout(15)
                    ->withHeaders([
                        'Authorization' => 'Bearer '.$this->vercelBlobToken(),
                        'x-api-version' => self::VERCEL_BLOB_API_VERSION,
                        'x-vercel-blob-store-id' => $this->vercelBlobStoreId(),
                    ])
                    ->post($this->vercelBlobApiUrl().'/delete', [
                        'urls' => [$this->vercelBlobObjectUrl($cleanPath)],
                    ]);
            } catch (\Throwable $e) {
                Log::warning('Vercel Blob delete exception', [
                    'path' => $cleanPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }

    private function storeToSupabase(string $relativePath, string $contents, string $mime): string
    {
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

    private function storeToVercelBlob(string $relativePath, string $contents, string $mime): string
    {
        $endpoint = $this->vercelBlobApiUrl().'/?pathname='.rawurlencode($relativePath);

        $response = Http::timeout(25)
            ->withHeaders([
                'Authorization' => 'Bearer '.$this->vercelBlobToken(),
                'x-api-version' => self::VERCEL_BLOB_API_VERSION,
                'x-vercel-blob-store-id' => $this->vercelBlobStoreId(),
                'x-vercel-blob-access' => $this->vercelBlobAccess(),
                'x-add-random-suffix' => '0',
                'x-allow-overwrite' => '1',
                'x-content-type' => $mime,
            ])
            ->withBody($contents, $mime)
            ->put($endpoint);

        if (! $response->successful()) {
            Log::error('Vercel Blob upload failed', [
                'status' => $response->status(),
                'path' => $relativePath,
                'body' => Str::limit($response->body(), 300),
            ]);
            throw new RuntimeException('Gagal mengunggah berkas ke Vercel Blob Storage (HTTP '.$response->status().').');
        }

        return $relativePath;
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

    private function vercelBlobToken(): string
    {
        return trim((string) config('services.vercel_blob.token', ''));
    }

    private function vercelBlobStoreId(): string
    {
        $configured = trim((string) config('services.vercel_blob.store_id', ''));
        if ($configured !== '') {
            return str_starts_with($configured, 'store_') ? substr($configured, 6) : $configured;
        }

        $token = $this->vercelBlobToken();
        $parts = explode('_', $token);

        return $parts[3] ?? '';
    }

    private function vercelBlobAccess(): string
    {
        $access = strtolower(trim((string) config('services.vercel_blob.access', 'private')));

        return in_array($access, ['private', 'public'], true) ? $access : 'private';
    }

    private function vercelBlobApiUrl(): string
    {
        return rtrim((string) config('services.vercel_blob.api_url', 'https://vercel.com/api/blob'), '/');
    }

    private function vercelBlobObjectUrl(string $cleanPath): string
    {
        $storeId = strtolower($this->vercelBlobStoreId());

        return sprintf(
            'https://%s.%s.blob.vercel-storage.com/%s',
            $storeId,
            $this->vercelBlobAccess(),
            $this->encodePath($cleanPath)
        );
    }

    private function encodePath(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    }
}
