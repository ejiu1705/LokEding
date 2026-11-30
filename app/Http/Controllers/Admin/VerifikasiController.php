<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiSertifikatRequest;
use App\Models\Kategori;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\Verifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('verifikasi-sertifikat');

        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status', '');
        $kategoriId = $request->query('kategori');
        $prodiId = $request->query('prodi');

        $sertifikats = Sertifikat::with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori', 'verifikasiTerakhir.admin'])
            ->when($status !== '', fn ($q) => $q->status($status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->when($prodiId, fn ($q) => $q->whereHas('mahasiswa', fn ($m) => $m->where('program_studi_id', (int) $prodiId)))
            ->when($cari !== '', function ($q) use ($cari): void {
                $q->where(function ($sub) use ($cari): void {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('nomor_sertifikat', 'like', "%{$cari}%")
                        ->orWhere('penyelenggara', 'like', "%{$cari}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', 'like', "%{$cari}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%")));
                });
            })
            ->orderByRaw("CASE status_verifikasi WHEN 'menunggu' THEN 1 WHEN 'ditolak' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $ringkasanStatus = [
            'semua' => Sertifikat::count(),
            'menunggu' => Sertifikat::menunggu()->count(),
            'disetujui' => Sertifikat::disetujui()->count(),
            'ditolak' => Sertifikat::ditolak()->count(),
        ];

        $kategoris = Kategori::orderBy('nama')->get();
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('admin.verifikasi.index', compact(
            'sertifikats',
            'ringkasanStatus',
            'kategoris',
            'programStudis',
            'cari',
            'status',
            'kategoriId',
            'prodiId'
        ));
    }

    public function show(Sertifikat $sertifikat): View
    {
        $this->authorize('verify', $sertifikat);

        $sertifikat->load([
            'mahasiswa.user',
            'mahasiswa.programStudi',
            'mahasiswa.dosen.user',
            'kategori',
            'verifikasis.admin',
        ]);

        return view('admin.verifikasi.show', compact('sertifikat'));
    }

    public function proses(VerifikasiSertifikatRequest $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('verify', $sertifikat);
        $data = $request->validated();

        DB::transaction(function () use ($request, $sertifikat, $data): void {
            $sertifikat->status_verifikasi = $data['status'];
            $sertifikat->save();

            Verifikasi::create([
                'sertifikat_id' => $sertifikat->id,
                'admin_id' => $request->user()->id,
                'status' => $data['status'],
                'catatan' => $data['catatan'] ?? ($data['status'] === Sertifikat::STATUS_DISETUJUI ? 'Dokumen sertifikat sah dan terverifikasi oleh BAAK ITB.' : null),
                'diverifikasi_pada' => now(),
            ]);
        });

        $label = $data['status'] === Sertifikat::STATUS_DISETUJUI ? 'disetujui' : 'ditolak';

        return redirect()->route('admin.verifikasi.index', ['status' => 'menunggu'])
            ->with('success', "Sertifikat \"{$sertifikat->judul}\" berhasil {$label} dan dicatat pada log verifikasi.");
    }
}
