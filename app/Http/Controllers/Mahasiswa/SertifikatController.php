<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSertifikatRequest;
use App\Http\Requests\UpdateSertifikatRequest;
use App\Models\Kategori;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status');
        $kategoriId = $request->query('kategori');

        $sertifikats = $mahasiswa->sertifikats()
            ->with(['kategori', 'verifikasiTerakhir.admin'])
            ->when($cari !== '', function ($q) use ($cari): void {
                $q->where(function ($sub) use ($cari): void {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('penyelenggara', 'like', "%{$cari}%")
                        ->orWhere('nomor_sertifikat', 'like', "%{$cari}%");
                });
            })
            ->when($status, fn ($q) => $q->status($status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->latest('tanggal_terbit')
            ->paginate(9)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.index', compact('sertifikats', 'kategoris', 'cari', 'status', 'kategoriId'));
    }

    public function create(): View
    {
        $this->authorize('create', Sertifikat::class);
        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.create', compact('kategoris'));
    }

    public function store(StoreSertifikatRequest $request): RedirectResponse
    {
        $this->authorize('create', Sertifikat::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $data = $request->validated();

        // [Tambahan di Luar Modul] Simpan file sertifikat dengan nama hash aman via Storage
        $filePath = $request->hasFile('file_sertifikat')
            ? $request->file('file_sertifikat')->store('sertifikat', 'public')
            : null;

        $sertifikat = new Sertifikat([
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'penyelenggara' => $data['penyelenggara'],
            'nomor_sertifikat' => $data['nomor_sertifikat'],
            'tanggal_terbit' => $data['tanggal_terbit'],
            'tanggal_kedaluwarsa' => $data['tanggal_kedaluwarsa'] ?? null,
            'file_path' => $filePath,
            'tautan_kredensial' => $data['tautan_kredensial'] ?? null,
        ]);

        // Set kepemilikan & status awal secara eksplisit (Anti-Mass Assignment, Modul VI)
        $sertifikat->mahasiswa_id = $mahasiswa->id;
        $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
        $sertifikat->save();

        return redirect()->route('mahasiswa.sertifikat.index')
            ->with('success', 'Sertifikat berhasil ditambahkan dan masuk antrean verifikasi BAAK ITB.');
    }

    public function show(Sertifikat $sertifikat): View
    {
        $this->authorize('view', $sertifikat);
        $sertifikat->load(['kategori', 'mahasiswa.user', 'verifikasis.admin']);

        return view('mahasiswa.sertifikat.show', compact('sertifikat'));
    }

    public function edit(Sertifikat $sertifikat): View
    {
        $this->authorize('update', $sertifikat);
        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.edit', compact('sertifikat', 'kategoris'));
    }

    public function update(UpdateSertifikatRequest $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('update', $sertifikat);
        $data = $request->validated();

        if ($request->hasFile('file_sertifikat')) {
            if ($sertifikat->file_path) {
                Storage::disk('public')->delete($sertifikat->file_path);
            }
            $sertifikat->file_path = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        $sertifikat->fill([
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'penyelenggara' => $data['penyelenggara'],
            'nomor_sertifikat' => $data['nomor_sertifikat'],
            'tanggal_terbit' => $data['tanggal_terbit'],
            'tanggal_kedaluwarsa' => $data['tanggal_kedaluwarsa'] ?? null,
            'tautan_kredensial' => $data['tautan_kredensial'] ?? null,
        ]);

        // Jika sertifikat sebelumnya ditolak atau diubah berkasnya, ajukan ulang untuk verifikasi
        if ($sertifikat->status_verifikasi === Sertifikat::STATUS_DITOLAK || $request->hasFile('file_sertifikat')) {
            $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
        }

        $sertifikat->save();

        return redirect()->route('mahasiswa.sertifikat.show', $sertifikat)
            ->with('success', 'Perubahan sertifikat berhasil disimpan.');
    }

    public function destroy(Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('delete', $sertifikat);

        if ($sertifikat->file_path) {
            Storage::disk('public')->delete($sertifikat->file_path);
        }

        $sertifikat->delete();

        return redirect()->route('mahasiswa.sertifikat.index')
            ->with('success', 'Sertifikat berhasil dihapus dari arsip Anda.');
    }
}
