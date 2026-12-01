<?php

namespace App\Providers;

use App\Models\Kategori;
use App\Models\Keahlian;
use App\Models\Mahasiswa;
use App\Models\Pengalaman;
use App\Models\Portofolio;
use App\Models\Sertifikat;
use App\Models\User;
use App\Policies\KategoriPolicy;
use App\Policies\KeahlianPolicy;
use App\Policies\MahasiswaPolicy;
use App\Policies\PengalamanPolicy;
use App\Policies\PortofolioPolicy;
use App\Policies\SertifikatPolicy;
use App\View\Composers\SidebarBadgeComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Modul III: Gunakan gaya paginasi Bootstrap 5
        Paginator::useBootstrapFive();

        // Modul II & III & VI: Proteksi N+1 Lazy Loading & Anti-Mass Assignment ketat
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());

        // Modul VI: Pendaftaran Policy Anti-IDOR / BOLA
        Gate::policy(Sertifikat::class, SertifikatPolicy::class);
        Gate::policy(Portofolio::class, PortofolioPolicy::class);
        Gate::policy(Keahlian::class, KeahlianPolicy::class);
        Gate::policy(Pengalaman::class, PengalamanPolicy::class);
        Gate::policy(Mahasiswa::class, MahasiswaPolicy::class);
        Gate::policy(Kategori::class, KategoriPolicy::class);

        // Modul VI: Gate Anti-BFLA
        Gate::define('verifikasi-sertifikat', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('kelola-kategori', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('kelola-prodi', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('kelola-pengguna', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('lihat-bimbingan', fn (User $user): bool => $user->hasAnyRole(['dosen', 'admin']));

        // Modul V & VI: Pembatasan percobaan login & endpoint API/media publik
        RateLimiter::for('login-attempt', fn (Request $request) => Limit::perMinute(10)->by(strtolower((string) $request->input('email')).'|'.$request->ip()));
        RateLimiter::for('api-public', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));
        RateLimiter::for('media-access', fn (Request $request) => Limit::perMinute(120)->by(($request->user()?->id ?? 'guest').'|'.$request->ip()));

        // Notifikasi angka dinamis untuk sidebar dan lonceng topbar sesuai peran & fungsinya
        View::composer(['partials.sidebar-nav', 'partials.topbar-notif'], SidebarBadgeComposer::class);
    }
}
