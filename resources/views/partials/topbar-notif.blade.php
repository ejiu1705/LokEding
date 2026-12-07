@auth
@php
    $b = $sidebarBadges ?? [];
    $notifTotal = (int) ($b['notif_total'] ?? 0);
    $notifTone = $b['notif_tone'] ?? 'pending';
    $notifItems = $b['notif_items'] ?? [];
@endphp
<div class="dropdown">
    <button type="button"
            class="btn btn-outline-slate btn-sm position-relative d-inline-flex align-items-center justify-content-center"
            style="width: 34px; height: 32px;"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Notifikasi"
            title="{{ $notifTotal > 0 ? $notifTotal . ' notifikasi menunggu perhatian' : 'Tidak ada notifikasi baru' }}">
        <i class="bi {{ $notifTotal > 0 ? 'bi-bell-fill' : 'bi-bell' }}"></i>
        @if ($notifTotal > 0)
            <span class="lok-topbar-notif-dot is-{{ $notifTone }}">{{ $notifTotal > 9 ? '9+' : $notifTotal }}</span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0 mt-2"
         style="width: 340px; max-width: 92vw; border-radius: 10px; overflow: hidden; border: 1px solid var(--border-subtle) !important;">
        <div class="px-3 py-2 d-flex align-items-center justify-content-between text-white" style="background: var(--itb-midnight);">
            <span class="small fw-bold">Notifikasi Aktivitas</span>
            @if ($notifTotal > 0)
                <span class="badge font-mono-tabular" style="background: rgba(208, 235, 226, 0.2); color: var(--itb-mint);">
                    {{ $notifTotal }} Baru
                </span>
            @endif
        </div>

        @if (empty($notifItems))
            <div class="p-4 text-center small text-secondary bg-white">
                <i class="bi bi-check2-circle fs-3 d-block mb-1" style="color: var(--itb-cerulean);"></i>
                Tidak ada permintaan atau tindakan tertunda saat ini.
            </div>
        @else
            <div class="list-group list-group-flush bg-white" style="max-height: 320px; overflow-y: auto;" data-lenis-prevent>
                @foreach ($notifItems as $item)
                    <a href="{{ $item['url'] }}" class="list-group-item list-group-item-action px-3 py-2 d-flex align-items-start gap-2">
                        <span class="mt-1 flex-shrink-0" style="color: {{ $item['tone'] === 'alert' ? '#DC2626' : ($item['tone'] === 'pending' ? '#B45309' : '#2B4963') }};">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </span>
                        <div class="min-w-0 flex-grow-1 overflow-hidden">
                            <div class="small fw-semibold text-truncate" style="color: var(--itb-midnight);">{{ $item['title'] }}</div>
                            <div class="font-mono-tabular text-secondary text-truncate" style="font-size: 0.72rem;">{{ $item['meta'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endauth
