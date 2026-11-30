<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }
}
