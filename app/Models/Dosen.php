<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosens';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nidn',
        'program_studi_id',
        'jabatan',
        'no_hp',
        'foto_profil',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function mahasiswas(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_id');
    }

    public function catatanPembimbings(): HasMany
    {
        return $this->hasMany(CatatanPembimbing::class, 'dosen_id');
    }

    public function inisial(): string
    {
        $nama = $this->relationLoaded('user') && $this->user ? $this->user->name : 'DS';
        $bersih = preg_replace('/^(Dr\.|Prof\.|Ir\.|Drs\.|H\.|Hj\.)\s+/i', '', trim($nama)) ?? $nama;
        $bagian = preg_split('/\s+/', trim($bersih)) ?: [];
        $inisial = '';
        foreach (array_slice($bagian, 0, 2) as $kata) {
            $inisial .= mb_strtoupper(mb_substr($kata, 0, 1));
        }

        return $inisial !== '' ? $inisial : 'DS';
    }

    public function fotoUrl(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        return url('/media/'.ltrim($this->foto_profil, '/'));
    }
}
