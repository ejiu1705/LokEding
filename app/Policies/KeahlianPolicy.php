<?php

namespace App\Policies;

use App\Models\Keahlian;
use App\Models\User;

class KeahlianPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['mahasiswa', 'dosen', 'admin']);
    }

    public function view(User $user, Keahlian $keahlian): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $keahlian->mahasiswa_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa !== null;
    }

    public function update(User $user, Keahlian $keahlian): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $keahlian->mahasiswa_id;
    }

    public function delete(User $user, Keahlian $keahlian): bool
    {
        return $user->hasRole('mahasiswa') && $user->mahasiswa?->id === $keahlian->mahasiswa_id;
    }
}
