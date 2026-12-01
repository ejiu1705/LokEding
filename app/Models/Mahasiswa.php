<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    /**
     * Daftar platform media sosial resmi yang didukung selain GitHub, LinkedIn, dan Website.
     * Field `domains` membatasi domain resmi agar tautan wajib cocok dengan platform yang dipilih
     * (kosong pada `lainnya` untuk mengizinkan tautan bebas berprotokol http/https).
     *
     * @var array<string, array{label: string, icon: string, placeholder: string, domains: list<string>}>
     */
    public const SOSMED_PLATFORMS = [
        'instagram' => ['label' => 'Instagram', 'icon' => 'bi-instagram', 'placeholder' => 'https://instagram.com/username', 'domains' => ['instagram.com', 'instagr.am']],
        'x' => ['label' => 'X (Twitter)', 'icon' => 'bi-twitter-x', 'placeholder' => 'https://x.com/username', 'domains' => ['x.com', 'twitter.com']],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'bi-tiktok', 'placeholder' => 'https://tiktok.com/@username', 'domains' => ['tiktok.com']],
        'youtube' => ['label' => 'YouTube', 'icon' => 'bi-youtube', 'placeholder' => 'https://youtube.com/@channel', 'domains' => ['youtube.com', 'youtu.be']],
        'dribbble' => ['label' => 'Dribbble', 'icon' => 'bi-dribbble', 'placeholder' => 'https://dribbble.com/username', 'domains' => ['dribbble.com']],
        'behance' => ['label' => 'Behance', 'icon' => 'bi-behance', 'placeholder' => 'https://behance.net/username', 'domains' => ['behance.net']],
        'medium' => ['label' => 'Medium / Blog', 'icon' => 'bi-medium', 'placeholder' => 'https://medium.com/@username', 'domains' => ['medium.com']],
        'facebook' => ['label' => 'Facebook', 'icon' => 'bi-facebook', 'placeholder' => 'https://facebook.com/username', 'domains' => ['facebook.com', 'fb.com', 'fb.me']],
        'telegram' => ['label' => 'Telegram', 'icon' => 'bi-telegram', 'placeholder' => 'https://t.me/username', 'domains' => ['t.me', 'telegram.me', 'telegram.org']],
        'kaggle' => ['label' => 'Kaggle / Riset', 'icon' => 'bi-bar-chart-line', 'placeholder' => 'https://kaggle.com/username', 'domains' => ['kaggle.com']],
        'lainnya' => ['label' => 'Tautan Lainnya', 'icon' => 'bi-link-45deg', 'placeholder' => 'https://tautan-anda.id', 'domains' => []],
    ];

    /**
     * Domain resmi untuk field tautan utama (GitHub & LinkedIn).
     *
     * @var array<string, list<string>>
     */
    public const PRIMARY_LINK_DOMAINS = [
        'github' => ['github.com'],
        'linkedin' => ['linkedin.com', 'lnkd.in'],
    ];

    /**
     * Memeriksa apakah host URL cocok secara ketat (domain utama atau subdomain sah)
     * dengan daftar domain resmi platform. Mencegah pemalsuan seperti fakeinstagram.com.
     *
     * @param  list<string>  $allowedDomains
     */
    public static function urlCocokDomain(string $url, array $allowedDomains): bool
    {
        if ($allowedDomains === []) {
            return true;
        }

        $host = parse_url(trim($url), PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return false;
        }

        $normalizedHost = rtrim(strtolower($host), '.');

        foreach ($allowedDomains as $domain) {
            $d = strtolower($domain);
            if ($normalizedHost === $d || str_ends_with($normalizedHost, '.'.$d)) {
                return true;
            }
        }

        return false;
    }

    public static function urlSesuaiPlatform(string $platform, string $url): bool
    {
        $meta = self::SOSMED_PLATFORMS[$platform] ?? null;
        if ($meta === null) {
            return false;
        }

        return self::urlCocokDomain($url, $meta['domains']);
    }

    /**
     * Kolom user_id dan dosen_id tidak dimasukkan ke $fillable bebas mahasiswa
     * untuk mencegah manipulasi kepemilikan/perwalian via Mass Assignment (Modul VI).
     *
     * @var list<string>
     */
    protected $fillable = [
        'program_studi_id',
        'nim',
        'angkatan',
        'headline',
        'bio',
        'foto_profil',
        'no_hp',
        'tampilkan_no_hp',
        'tautan_github',
        'tautan_linkedin',
        'tautan_website',
        'sosial_media',
        'slug',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'tampilkan_no_hp' => 'boolean',
            'sosial_media' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }

    public function sertifikatDisetujui(): HasMany
    {
        return $this->hasMany(Sertifikat::class)->where('status_verifikasi', 'disetujui');
    }

    public function portofolios(): HasMany
    {
        return $this->hasMany(Portofolio::class);
    }

    public function keahlians(): HasMany
    {
        return $this->hasMany(Keahlian::class);
    }

    public function pengalamans(): HasMany
    {
        return $this->hasMany(Pengalaman::class);
    }

    public function catatanPembimbings(): HasMany
    {
        return $this->hasMany(CatatanPembimbing::class);
    }

    /**
     * Local Query Scope untuk pencarian nama, NIM, atau headline (Modul II & III).
     */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);
        if ($kataKunci === '') {
            return $query;
        }

        $like = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->where(function (Builder $q) use ($kataKunci, $like): void {
            $q->where('nim', $like, "%{$kataKunci}%")
                ->orWhere('headline', $like, "%{$kataKunci}%")
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', $like, "%{$kataKunci}%"))
                ->orWhereHas('keahlians', fn (Builder $k) => $k->where('nama_keahlian', $like, "%{$kataKunci}%"));
        });
    }

    public function scopeProdi(Builder $query, $prodiId): Builder
    {
        if (empty($prodiId)) {
            return $query;
        }

        return $query->where('program_studi_id', (int) $prodiId);
    }

    public function scopeAngkatan(Builder $query, $angkatan): Builder
    {
        if (empty($angkatan)) {
            return $query;
        }

        return $query->where('angkatan', (int) $angkatan);
    }

    public function scopeKeahlian(Builder $query, ?string $keahlian): Builder
    {
        $keahlian = trim((string) $keahlian);
        if ($keahlian === '') {
            return $query;
        }

        $like = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->whereHas('keahlians', fn (Builder $q) => $q->where('nama_keahlian', $like, "%{$keahlian}%"));
    }

    public function inisial(): string
    {
        $nama = $this->relationLoaded('user') && $this->user ? $this->user->name : 'IT';
        $bagian = preg_split('/\s+/', trim($nama)) ?: [];
        $inisial = '';
        foreach (array_slice($bagian, 0, 2) as $kata) {
            $inisial .= mb_strtoupper(mb_substr($kata, 0, 1));
        }

        return $inisial !== '' ? $inisial : 'IT';
    }

    public function fotoUrl(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        return url('/media/'.ltrim($this->foto_profil, '/'));
    }

    /**
     * Menghasilkan tautan WhatsApp yang aman jika nomor telepon valid.
     */
    public function whatsappUrl(): ?string
    {
        if (! $this->no_hp) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->no_hp) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * Gabungan terstruktur seluruh tautan eksternal (GitHub, LinkedIn, Website + Media Sosial Dinamis).
     *
     * @return list<array{platform: string, label: string, icon: string, url: string}>
     */
    public function daftarTautanSosial(): array
    {
        $links = [];

        if ($this->tautan_github) {
            $links[] = [
                'platform' => 'github',
                'label' => 'GitHub',
                'icon' => 'bi-github',
                'url' => $this->tautan_github,
            ];
        }

        if ($this->tautan_linkedin) {
            $links[] = [
                'platform' => 'linkedin',
                'label' => 'LinkedIn',
                'icon' => 'bi-linkedin',
                'url' => $this->tautan_linkedin,
            ];
        }

        if ($this->tautan_website) {
            $links[] = [
                'platform' => 'website',
                'label' => 'Website Pribadi',
                'icon' => 'bi-globe',
                'url' => $this->tautan_website,
            ];
        }

        foreach (($this->sosial_media ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $platform = (string) ($item['platform'] ?? 'lainnya');
            $url = trim((string) ($item['url'] ?? ''));
            if ($url === '' || ! preg_match('#^https?://#i', $url)) {
                continue;
            }
            $meta = self::SOSMED_PLATFORMS[$platform] ?? self::SOSMED_PLATFORMS['lainnya'];
            $customLabel = trim((string) ($item['label'] ?? ''));
            $links[] = [
                'platform' => $platform,
                'label' => $customLabel !== '' ? $customLabel : $meta['label'],
                'icon' => $meta['icon'],
                'url' => $url,
            ];
        }

        return $links;
    }

    /**
     * Menghitung persentase kelengkapan profil untuk indikator progres Dashboard Mahasiswa.
     *
     * @return array{persen: int, item: list<array{label: string, selesai: bool}>}
     */
    public function ringkasanKelengkapan(int $jumlahSertifikat, int $jumlahPortofolio, int $jumlahKeahlian, int $jumlahPengalaman): array
    {
        $punyaSosmed = count($this->daftarTautanSosial()) > 0;

        $item = [
            ['label' => 'Headline profesional & bio singkat', 'selesai' => filled($this->headline) && filled($this->bio)],
            ['label' => 'Nomor telepon / WhatsApp akademik terisi', 'selesai' => filled($this->no_hp)],
            ['label' => 'Tautan GitHub, LinkedIn, atau media sosial aktif', 'selesai' => $punyaSosmed],
            ['label' => 'Minimal 1 sertifikat diunggah', 'selesai' => $jumlahSertifikat > 0],
            ['label' => 'Minimal 1 karya portofolio', 'selesai' => $jumlahPortofolio > 0],
            ['label' => 'Minimal 2 keahlian tercatat', 'selesai' => $jumlahKeahlian >= 2],
            ['label' => 'Minimal 1 riwayat pengalaman', 'selesai' => $jumlahPengalaman > 0],
        ];

        $selesai = collect($item)->where('selesai', true)->count();
        $persen = (int) round(($selesai / count($item)) * 100);

        return [
            'persen' => $persen,
            'item' => $item,
        ];
    }
}
