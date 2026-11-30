<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengalamanRequest;
use App\Http\Requests\UpdatePengalamanRequest;
use App\Models\Pengalaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengalamanController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $jenis = $request->query('jenis');

        $pengalamans = $mahasiswa->pengalamans()
            ->when(in_array($jenis, Pengalaman::JENIS_LIST, true), fn ($q) => $q->where('jenis', $jenis))
            ->orderByDesc('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.pengalaman.index', compact('pengalamans', 'jenis'));
    }

    public function create(): View
    {
        $this->authorize('create', Pengalaman::class);

        return view('mahasiswa.pengalaman.create');
    }

    public function store(StorePengalamanRequest $request): RedirectResponse
    {
        $this->authorize('create', Pengalaman::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();

        $mahasiswa->pengalamans()->create($request->validated());

        return redirect()->route('mahasiswa.pengalaman.index')
            ->with('success', 'Riwayat pengalaman berhasil ditambahkan.')
            ->with('popup_title', 'Pengalaman Ditambahkan');
    }

    public function show(Pengalaman $pengalaman): RedirectResponse
    {
        $this->authorize('view', $pengalaman);

        return redirect()->route('mahasiswa.pengalaman.edit', $pengalaman);
    }

    public function edit(Pengalaman $pengalaman): View
    {
        $this->authorize('update', $pengalaman);

        return view('mahasiswa.pengalaman.edit', compact('pengalaman'));
    }

    public function update(UpdatePengalamanRequest $request, Pengalaman $pengalaman): RedirectResponse
    {
        $this->authorize('update', $pengalaman);
        $pengalaman->update($request->validated());

        return redirect()->route('mahasiswa.pengalaman.index')
            ->with('success', 'Riwayat pengalaman berhasil diperbarui.')
            ->with('popup_title', 'Pengalaman Diperbarui');
    }

    public function destroy(Pengalaman $pengalaman): RedirectResponse
    {
        $this->authorize('delete', $pengalaman);
        $pengalaman->delete();

        return redirect()->route('mahasiswa.pengalaman.index')
            ->with('success', 'Riwayat pengalaman berhasil dihapus.');
    }
}
