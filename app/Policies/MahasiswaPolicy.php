<?php

namespace App\Policies;

use App\Models\Mahasiswa;
use App\Models\User;

class MahasiswaPolicy
{
    /**
     * Anti-IDOR Dosen (Modul VI): Dosen hanya boleh meninjau mahasiswa
     * yang berada di bawah perwaliannya (dosen_id cocok).
     */
    public function viewBimbingan(User $user, Mahasiswa $mahasiswa): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('dosen')
            && $user->dosen !== null
            && $mahasiswa->dosen_id === $user->dosen->id;
    }

    public function beriCatatan(User $user, Mahasiswa $mahasiswa): bool
    {
        return $user->hasRole('dosen')
            && $user->dosen !== null
            && $mahasiswa->dosen_id === $user->dosen->id;
    }

    public function updateProfil(User $user, Mahasiswa $mahasiswa): bool
    {
        return $user->hasRole('mahasiswa') && $mahasiswa->user_id === $user->id;
    }
}
