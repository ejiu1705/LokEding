<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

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
        'tautan_github',
        'tautan_linkedin',
        'tautan_website',
        'slug',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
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
     * Menghitung persentase kelengkapan profil untuk indikator progres Dashboard Mahasiswa.
     *
     * @return array{persen: int, item: list<array{label: string, selesai: bool}>}
     */
    public function ringkasanKelengkapan(int $jumlahSertifikat, int $jumlahPortofolio, int $jumlahKeahlian, int $jumlahPengalaman): array
    {
        $item = [
            ['label' => 'Headline profesional & bio singkat', 'selesai' => filled($this->headline) && filled($this->bio)],
            ['label' => 'Tautan GitHub atau LinkedIn aktif', 'selesai' => filled($this->tautan_github) || filled($this->tautan_linkedin)],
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
