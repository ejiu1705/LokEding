<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortofolioRequest;
use App\Http\Requests\UpdatePortofolioRequest;
use App\Models\Portofolio;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $cari = trim((string) $request->query('cari', ''));
        $tahun = $request->query('tahun');
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $portofolios = $mahasiswa->portofolios()
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('judul', $like, "%{$cari}%")
                        ->orWhere('teknologi', $like, "%{$cari}%")
                        ->orWhere('deskripsi', $like, "%{$cari}%");
                });
            })
            ->when($tahun, fn ($q) => $q->where('tahun', (int) $tahun))
            ->orderByDesc('tahun')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('mahasiswa.portofolio.index', compact('portofolios', 'cari', 'tahun'));
    }

    public function create(): View
    {
        $this->authorize('create', Portofolio::class);

        return view('mahasiswa.portofolio.create');
    }

    public function store(StorePortofolioRequest $request): RedirectResponse
    {
        $this->authorize('create', Portofolio::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $data = $request->validated();

        $thumbnailPath = $request->hasFile('thumbnail_file')
            ? $this->media->store($request->file('thumbnail_file'), 'portofolio')
            : null;

        try {
            $mahasiswa->portofolios()->create([
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'teknologi' => $data['teknologi'],
                'tautan_demo' => $data['tautan_demo'] ?? null,
                'tautan_repo' => $data['tautan_repo'] ?? null,
                'thumbnail' => $thumbnailPath,
                'tahun' => $data['tahun'],
            ]);
        } catch (\Throwable $e) {
            $this->media->delete($thumbnailPath);
            throw $e;
        }

        return redirect()->route('mahasiswa.portofolio.index')
            ->with('success', 'Karya portofolio berhasil ditambahkan ke profil Anda.')
            ->with('popup_title', 'Portofolio Ditambahkan');
    }

    public function show(Portofolio $portofolio): View
    {
        $this->authorize('view', $portofolio);
        $portofolio->load('mahasiswa.user');

        return view('mahasiswa.portofolio.show', compact('portofolio'));
    }

    public function edit(Portofolio $portofolio): View
    {
        $this->authorize('update', $portofolio);

        return view('mahasiswa.portofolio.edit', compact('portofolio'));
    }

    public function update(UpdatePortofolioRequest $request, Portofolio $portofolio): RedirectResponse
    {
        $this->authorize('update', $portofolio);
        $data = $request->validated();

        $oldThumbnail = $portofolio->thumbnail;
        $newThumbnail = $request->hasFile('thumbnail_file')
            ? $this->media->store($request->file('thumbnail_file'), 'portofolio')
            : null;
        $shouldRemoveOld = ($newThumbnail !== null && $oldThumbnail) || (! empty($data['hapus_thumbnail']) && $oldThumbnail);

        try {
            if ($newThumbnail !== null) {
                $portofolio->thumbnail = $newThumbnail;
            } elseif (! empty($data['hapus_thumbnail'])) {
                $portofolio->thumbnail = null;
            }

            $portofolio->fill([
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'teknologi' => $data['teknologi'],
                'tautan_demo' => $data['tautan_demo'] ?? null,
                'tautan_repo' => $data['tautan_repo'] ?? null,
                'tahun' => $data['tahun'],
            ]);
            $portofolio->save();
        } catch (\Throwable $e) {
            if ($newThumbnail !== null) {
                $this->media->delete($newThumbnail);
            }
            throw $e;
        }

        if ($shouldRemoveOld) {
            $this->media->delete($oldThumbnail);
        }

        return redirect()->route('mahasiswa.portofolio.index')
            ->with('success', 'Portofolio karya berhasil diperbarui.')
            ->with('popup_title', 'Portofolio Diperbarui');
    }

    public function destroy(Portofolio $portofolio): RedirectResponse
    {
        $this->authorize('delete', $portofolio);

        $thumbnail = $portofolio->thumbnail;
        $portofolio->delete();
        $this->media->delete($thumbnail);

        return redirect()->route('mahasiswa.portofolio.index')
            ->with('success', 'Karya portofolio berhasil dihapus.');
    }
}
