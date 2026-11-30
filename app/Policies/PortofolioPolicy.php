<?php

namespace App\Policies;

use App\Models\Portofolio;
use App\Models\User;

class PortofolioPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['mahasiswa', 'dosen', 'admin']);
    }

    public function view(User $user, Portofolio $portofolio): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('mahasiswa') && $user->mahasiswa?->id === $portofolio->mahasiswa_id) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            $portofolio->loadMissing('mahasiswa');

            return $user->dosen?->id !== null && $user->dosen->id === $portofolio->mahasiswa?->dosen_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa !== null;
    }

    public function update(User $user, Portofolio $portofolio): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $portofolio->mahasiswa_id;
    }

    public function delete(User $user, Portofolio $portofolio): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $portofolio->mahasiswa_id;
    }
}
