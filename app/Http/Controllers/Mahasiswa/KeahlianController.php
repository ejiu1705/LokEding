<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKeahlianRequest;
use App\Http\Requests\UpdateKeahlianRequest;
use App\Models\Keahlian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeahlianController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $tingkat = $request->query('tingkat');

        $keahlians = $mahasiswa->keahlians()
            ->when(in_array($tingkat, Keahlian::TINGKAT_LIST, true), fn ($q) => $q->where('tingkat', $tingkat))
            ->orderByRaw("CASE tingkat WHEN 'Mahir' THEN 1 WHEN 'Menengah' THEN 2 ELSE 3 END")
            ->orderBy('nama_keahlian')
            ->paginate(12)
            ->withQueryString();

        return view('mahasiswa.keahlian.index', compact('keahlians', 'tingkat'));
    }

    public function create(): View
    {
        $this->authorize('create', Keahlian::class);

        return view('mahasiswa.keahlian.create');
    }

    public function store(StoreKeahlianRequest $request): RedirectResponse
    {
        $this->authorize('create', Keahlian::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();

        $mahasiswa->keahlians()->create($request->validated());

        return redirect()->route('mahasiswa.keahlian.index')
            ->with('success', 'Keahlian baru berhasil ditambahkan.')
            ->with('popup_title', 'Keahlian Ditambahkan');
    }

    public function show(Keahlian $keahlian): RedirectResponse
    {
        $this->authorize('view', $keahlian);

        return redirect()->route('mahasiswa.keahlian.edit', $keahlian);
    }

    public function edit(Keahlian $keahlian): View
    {
        $this->authorize('update', $keahlian);

        return view('mahasiswa.keahlian.edit', compact('keahlian'));
    }

    public function update(UpdateKeahlianRequest $request, Keahlian $keahlian): RedirectResponse
    {
        $this->authorize('update', $keahlian);
        $keahlian->update($request->validated());

        return redirect()->route('mahasiswa.keahlian.index')
            ->with('success', 'Data keahlian berhasil diperbarui.')
            ->with('popup_title', 'Keahlian Diperbarui');
    }

    public function destroy(Keahlian $keahlian): RedirectResponse
    {
        $this->authorize('delete', $keahlian);
        $keahlian->delete();

        return redirect()->route('mahasiswa.keahlian.index')
            ->with('success', 'Keahlian berhasil dihapus.');
    }
}
