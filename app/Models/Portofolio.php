<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolios';

    /**
     * mahasiswa_id diset dari user login di controller (Anti-Mass Assignment, Modul VI).
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'deskripsi',
        'teknologi',
        'tautan_demo',
        'tautan_repo',
        'thumbnail',
        'tahun',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    /**
     * @return list<string>
     */
    public function daftarTeknologi(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->teknologi))));
    }

    public function thumbnailUrl(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        return Storage::disk('public')->url($this->thumbnail);
    }
}
