<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'kelola-pengguna',
            'kelola-prodi',
            'kelola-kategori',
            'verifikasi-sertifikat',
            'lihat-bimbingan',
            'beri-catatan-bimbingan',
            'kelola-data-mahasiswa',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            'kelola-pengguna',
            'kelola-prodi',
            'kelola-kategori',
            'verifikasi-sertifikat',
            'lihat-bimbingan',
        ]);

        $dosen = Role::findOrCreate('dosen', 'web');
        $dosen->syncPermissions([
            'lihat-bimbingan',
            'beri-catatan-bimbingan',
        ]);

        $mahasiswa = Role::findOrCreate('mahasiswa', 'web');
        $mahasiswa->syncPermissions([
            'kelola-data-mahasiswa',
        ]);
    }
}
