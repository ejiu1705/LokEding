<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengalaman extends Model
{
    use HasFactory;

    protected $table = 'pengalamans';

    public const JENIS_LIST = ['Organisasi', 'Magang', 'Kepanitiaan', 'Asisten', 'Penghargaan'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'judul_posisi',
        'organisasi',
        'jenis',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function rentangPeriode(): string
    {
        $mulai = $this->tanggal_mulai?->translatedFormat('M Y') ?? '-';
        $selesai = $this->tanggal_selesai?->translatedFormat('M Y') ?? 'Sekarang';

        return "{$mulai} — {$selesai}";
    }
}
