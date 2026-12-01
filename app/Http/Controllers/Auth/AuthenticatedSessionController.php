<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();
        $defaultUrl = route($user->dashboardRouteName());

        // Cegah redirect()->intended() melempar pengguna ke area peran lain (403 pasca login)
        $intended = $request->session()->pull('url.intended');
        if (is_string($intended) && $this->isIntendedAllowedForUser($intended, $user)) {
            return redirect()->to($intended)
                ->with('success', "Selamat datang kembali, {$user->name}.");
        }

        return redirect()->to($defaultUrl)
            ->with('success', "Selamat datang kembali, {$user->name}.");
    }

    private function isIntendedAllowedForUser(string $url, \App\Models\User $user): bool
    {
        $path = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');

        if (str_starts_with($path, '/admin')) {
            return $user->hasRole('admin');
        }
        if (str_starts_with($path, '/dosen')) {
            return $user->hasRole('dosen');
        }
        if (str_starts_with($path, '/mahasiswa')) {
            return $user->hasRole('mahasiswa');
        }

        return true;
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sesi LokEding.');
    }
}
