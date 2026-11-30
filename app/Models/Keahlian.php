<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keahlian extends Model
{
    use HasFactory;

    protected $table = 'keahlians';

    public const TINGKAT_LIST = ['Dasar', 'Menengah', 'Mahir'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_keahlian',
        'tingkat',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function persentaseKemahiran(): int
    {
        return match ($this->tingkat) {
            'Mahir' => 92,
            'Menengah' => 66,
            default => 38,
        };
    }
}
