<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MahasiswaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $cari = trim((string) $request->query('cari', ''));
        $prodi = $request->query('prodi');
        $angkatan = $request->query('angkatan');
        $keahlian = trim((string) $request->query('keahlian', ''));
        $urut = (string) $request->query('urut', 'sertifikat');

        // Modul VI: Whitelist kolom pengurutan anti-SQL Injection
        $urutValid = ['sertifikat', 'terbaru', 'angkatan'];
        if (! in_array($urut, $urutValid, true)) {
            $urut = 'sertifikat';
        }

        $query = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
            ->with(['user', 'programStudi', 'keahlians'])
            ->withCount(['sertifikatDisetujui', 'portofolios', 'keahlians'])
            ->cari($cari)
            ->prodi($prodi)
            ->angkatan($angkatan)
            ->keahlian($keahlian);

        match ($urut) {
            'terbaru' => $query->latest(),
            'angkatan' => $query->orderByDesc('angkatan')->orderBy('nim'),
            default => $query->orderByDesc('sertifikat_disetujui_count')->orderByDesc('portofolios_count'),
        };

        $mahasiswas = $query->paginate(9)->withQueryString();

        return MahasiswaResource::collection($mahasiswas);
    }

    public function show(string $nim): MahasiswaResource
    {
        $mahasiswa = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
            ->with([
            'user',
            'programStudi',
            'dosen.user',
            'sertifikatDisetujui' => fn ($q) => $q->with('kategori')->latest('tanggal_terbit'),
            'portofolios' => fn ($q) => $q->orderByDesc('tahun'),
            'keahlians' => fn ($q) => $q->orderBy('nama_keahlian'),
            'pengalamans' => fn ($q) => $q->orderByDesc('tanggal_mulai'),
        ])
            ->withCount(['sertifikatDisetujui', 'portofolios', 'keahlians'])
            ->where('nim', $nim)
            ->firstOrFail();

        return new MahasiswaResource($mahasiswa);
    }
}
