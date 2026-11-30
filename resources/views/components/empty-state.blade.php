@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data tercatat',
    'description' => 'Data yang ditambahkan akan tampil terstruktur di sini.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="lok-card p-4 p-md-5 text-center" data-reveal>
    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-3"
         style="width: 56px; height: 56px; background: var(--itb-mint-soft); color: var(--itb-slate); border: 1px solid var(--border-subtle);">
        <i class="bi {{ $icon }} fs-4"></i>
    </div>
    <h3 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $title }}</h3>
    <p class="small mb-0 mx-auto" style="max-width: 420px; color: var(--text-secondary);">
        {{ $description }}
    </p>
    @if ($actionUrl && $actionLabel)
        <div class="mt-3">
            <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>{{ $actionLabel }}
            </a>
        </div>
    @endif
    {{ $slot }}
</div>
