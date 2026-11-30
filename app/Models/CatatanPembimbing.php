<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * [Tambahan di Luar Modul]
 * Menyimpan catatan/rekomendasi pembimbing akademik kepada mahasiswa perwalian.
 */
class CatatanPembimbing extends Model
{
    use HasFactory;

    protected $table = 'catatan_pembimbings';

    public const KATEGORI_LIST = ['Rekomendasi', 'Evaluasi', 'Apresiasi'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_catatan',
        'isi_catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }
}
