<?php

namespace App\Policies;

use App\Models\Sertifikat;
use App\Models\User;

class SertifikatPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['mahasiswa', 'dosen', 'admin']);
    }

    public function view(User $user, Sertifikat $sertifikat): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('mahasiswa') && $user->mahasiswa?->id === $sertifikat->mahasiswa_id) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            $sertifikat->loadMissing('mahasiswa');

            return $user->dosen?->id !== null && $user->dosen->id === $sertifikat->mahasiswa?->dosen_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa !== null;
    }

    public function update(User $user, Sertifikat $sertifikat): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $sertifikat->mahasiswa_id;
    }

    public function delete(User $user, Sertifikat $sertifikat): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $sertifikat->mahasiswa_id;
    }

    public function verify(User $user, Sertifikat $sertifikat): bool
    {
        return $user->hasRole('admin');
    }
}
