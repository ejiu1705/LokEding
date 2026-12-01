<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSertifikatRequest;
use App\Http\Requests\UpdateSertifikatRequest;
use App\Http\Resources\V1\SertifikatResource;
use App\Models\Sertifikat;
use App\Services\MediaStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
class SertifikatController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}
    public function index(Request $request): AnonymousResourceCollection|JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;
        if (! $mahasiswa) {
            return response()->json([
                'message' => 'Endpoint ini khusus untuk akun mahasiswa yang memiliki profil akademik.',
            ], 403);
        }

        $sertifikats = $mahasiswa->sertifikats()
            ->with('kategori')
            ->when($request->query('status'), fn ($q, $status) => $q->status((string) $status))
            ->latest('tanggal_terbit')
            ->paginate(10)
            ->withQueryString();

        return SertifikatResource::collection($sertifikats);
    }

    public function store(StoreSertifikatRequest $request): JsonResponse
    {
        $this->authorize('create', Sertifikat::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $data = $request->validated();

        $filePath = $request->hasFile('file_sertifikat')
            ? $this->media->store($request->file('file_sertifikat'), 'sertifikat')
            : null;

        try {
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

            // Set kepemilikan dan status awal secara eksplisit (Anti-Mass Assignment, Modul VI)
            $sertifikat->mahasiswa_id = $mahasiswa->id;
            $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
            $sertifikat->save();
        } catch (\Throwable $e) {
            $this->media->delete($filePath);
            throw $e;
        }

        $sertifikat->load('kategori');

        return (new SertifikatResource($sertifikat))
            ->additional(['message' => 'Sertifikat berhasil dibuat dan menunggu verifikasi.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Sertifikat $sertifikat): SertifikatResource
    {
        $this->authorize('view', $sertifikat);
        $sertifikat->load('kategori');

        return new SertifikatResource($sertifikat);
    }

    public function update(UpdateSertifikatRequest $request, Sertifikat $sertifikat): SertifikatResource
    {
        $this->authorize('update', $sertifikat);
        $data = $request->validated();

        $oldPath = $sertifikat->file_path;
        $newPath = $request->hasFile('file_sertifikat')
            ? $this->media->store($request->file('file_sertifikat'), 'sertifikat')
            : null;

        try {
            if ($newPath !== null) {
                $sertifikat->file_path = $newPath;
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

            if (
                $sertifikat->status_verifikasi === Sertifikat::STATUS_DITOLAK
                || $newPath !== null
                || ($sertifikat->status_verifikasi === Sertifikat::STATUS_DISETUJUI && $sertifikat->isDirty())
            ) {
                $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
            }

            $sertifikat->save();
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                $this->media->delete($newPath);
            }
            throw $e;
        }

        if ($newPath !== null && $oldPath) {
            $this->media->delete($oldPath);
        }

        $sertifikat->load('kategori');

        return new SertifikatResource($sertifikat);
    }

    public function destroy(Sertifikat $sertifikat): JsonResponse
    {
        $this->authorize('delete', $sertifikat);

        $filePath = $sertifikat->file_path;
        $sertifikat->delete();
        $this->media->delete($filePath);

        return response()->json(null, 204);
    }
}
