<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('auth.register', compact('programStudis'));
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole('mahasiswa');

            // Tugaskan dosen pembimbing default dari prodi terkait jika tersedia
            $dosenDefault = Dosen::where('program_studi_id', $data['program_studi_id'])->first()
                ?? Dosen::first();

            $slugBase = Str::slug($data['name'].'-'.substr($data['nim'], -4));
            $slug = Mahasiswa::where('slug', $slugBase)->exists()
                ? $slugBase.'-'.Str::lower(Str::random(4))
                : $slugBase;

            $mahasiswa = new Mahasiswa([
                'program_studi_id' => $data['program_studi_id'],
                'nim' => $data['nim'],
                'angkatan' => $data['angkatan'],
                'headline' => 'Mahasiswa Aktif Institut Teknologi Bangkalan',
                'slug' => $slug,
            ]);
            $mahasiswa->user_id = $user->id;
            $mahasiswa->dosen_id = $dosenDefault?->id;
            $mahasiswa->save();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pendaftaran mahasiswa ITB berhasil. Lengkapi profil dan unggah sertifikat pertama Anda.');
    }
}
