<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Kategori::class);
        $cari = trim((string) $request->query('cari', ''));
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $kategoris = Kategori::withCount('sertifikats')
            ->when($cari !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', $like, "%{$cari}%")->orWhere('deskripsi', $like, "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris', 'cari'));
    }

    public function create(): View
    {
        $this->authorize('create', Kategori::class);

        return view('admin.kategori.create');
    }

    public function store(StoreKategoriRequest $request): RedirectResponse
    {
        $this->authorize('create', Kategori::class);
        Kategori::create($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori sertifikat baru berhasil ditambahkan.');
    }

    public function show(Kategori $kategori): RedirectResponse
    {
        $this->authorize('view', $kategori);

        return redirect()->route('admin.kategori.edit', $kategori);
    }

    public function edit(Kategori $kategori): View
    {
        $this->authorize('update', $kategori);

        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(UpdateKategoriRequest $request, Kategori $kategori): RedirectResponse
    {
        $this->authorize('update', $kategori);
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori sertifikat berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $this->authorize('delete', $kategori);

        if ($kategori->sertifikats()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh sertifikat mahasiswa.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori sertifikat berhasil dihapus.');
    }
}
