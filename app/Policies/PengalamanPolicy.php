<?php

namespace App\Policies;

use App\Models\Pengalaman;
use App\Models\User;

class PengalamanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['mahasiswa', 'dosen', 'admin']);
    }

    public function view(User $user, Pengalaman $pengalaman): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $pengalaman->mahasiswa_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa !== null;
    }

    public function update(User $user, Pengalaman $pengalaman): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $pengalaman->mahasiswa_id;
    }

    public function delete(User $user, Pengalaman $pengalaman): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $pengalaman->mahasiswa_id;
    }
}
