<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Sertifikat extends Model
{
    use HasFactory;

    protected $table = 'sertifikats';

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';

    /**
     * mahasiswa_id dan status_verifikasi sengaja TIDAK dimasukkan ke $fillable
     * sebagai perlindungan Mass Assignment (Modul III & VI).
     *
     * @var list<string>
     */
    protected $fillable = [
        'kategori_id',
        'judul',
        'penyelenggara',
        'nomor_sertifikat',
        'tanggal_terbit',
        'tanggal_kedaluwarsa',
        'file_path',
        'tautan_kredensial',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_kedaluwarsa' => 'date',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function verifikasis(): HasMany
    {
        return $this->hasMany(Verifikasi::class)->latest('diverifikasi_pada');
    }

    public function verifikasiTerakhir(): HasOne
    {
        return $this->hasOne(Verifikasi::class)->latestOfMany('diverifikasi_pada');
    }

    /**
     * Local Query Scopes (Modul II).
     */
    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status_verifikasi', self::STATUS_DISETUJUI);
    }

    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status_verifikasi', self::STATUS_MENUNGGU);
    }

    public function scopeDitolak(Builder $query): Builder
    {
        return $query->where('status_verifikasi', self::STATUS_DITOLAK);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, [self::STATUS_MENUNGGU, self::STATUS_DISETUJUI, self::STATUS_DITOLAK], true)) {
            return $query->where('status_verifikasi', $status);
        }

        return $query;
    }

    public function fileUrl(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return url('/media/'.ltrim($this->file_path, '/'));
    }

    public function downloadUrl(): ?string
    {
        $url = $this->fileUrl();

        return $url ? $url.'?download=1' : null;
    }

    public function isPdf(): bool
    {
        return $this->file_path !== null && str_ends_with(strtolower($this->file_path), '.pdf');
    }

    public function isKedaluwarsa(): bool
    {
        return $this->tanggal_kedaluwarsa !== null && $this->tanggal_kedaluwarsa->isPast();
    }
}
