<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.password');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        // Cabut seluruh token API lama & regenerasi session ID pasca ganti kata sandi (Keamanan Sesi OWASP)
        $user->tokens()->delete();
        $request->session()->regenerate();

        return redirect()->route('akun.password.edit')
            ->with('success', 'Kata sandi akun LokEding Anda berhasil diperbarui dan seluruh token API lama telah dicabut.')
            ->with('popup_title', 'Kata Sandi Diperbarui');
    }
}
