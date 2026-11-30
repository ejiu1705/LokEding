<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramStudiRequest;
use App\Http\Requests\UpdateProgramStudiRequest;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('kelola-prodi');
        $cari = trim((string) $request->query('cari', ''));
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $prodis = ProgramStudi::withCount(['mahasiswas', 'dosens'])
            ->when($cari !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', $like, "%{$cari}%")->orWhere('kode_prodi', $like, "%{$cari}%")))
            ->orderBy('kode_prodi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.prodi.index', compact('prodis', 'cari'));
    }

    public function create(): View
    {
        $this->authorize('kelola-prodi');

        return view('admin.prodi.create');
    }

    public function store(StoreProgramStudiRequest $request): RedirectResponse
    {
        $this->authorize('kelola-prodi');
        ProgramStudi::create($request->validated());

        return redirect()->route('admin.prodi.index')
            ->with('success', 'Program studi baru berhasil ditambahkan.');
    }

    public function show(ProgramStudi $prodi): RedirectResponse
    {
        $this->authorize('kelola-prodi');

        return redirect()->route('admin.prodi.edit', $prodi);
    }

    public function edit(ProgramStudi $prodi): View
    {
        $this->authorize('kelola-prodi');

        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(UpdateProgramStudiRequest $request, ProgramStudi $prodi): RedirectResponse
    {
        $this->authorize('kelola-prodi');
        $prodi->update($request->validated());

        return redirect()->route('admin.prodi.index')
            ->with('success', 'Data program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $prodi): RedirectResponse
    {
        $this->authorize('kelola-prodi');

        if ($prodi->mahasiswas()->exists() || $prodi->dosens()->exists()) {
            return redirect()->route('admin.prodi.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki mahasiswa atau dosen terdaftar.');
        }

        $prodi->delete();

        return redirect()->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
