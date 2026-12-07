@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data tercatat',
    'description' => 'Data yang ditambahkan akan tampil terstruktur di sini.',
    'actionUrl' => null,
    'actionLabel' => null,
    'boxed' => true,
])

<div class="{{ $boxed ? 'lok-card p-4' : 'py-3 px-2' }} text-center" @if ($boxed) data-reveal @endif>
    <div class="mx-auto mb-2 d-inline-flex align-items-center justify-content-center rounded-3"
         style="width: 46px; height: 46px; background: var(--itb-mint-soft); color: var(--itb-slate); border: 1px solid var(--border-subtle);">
        <i class="bi {{ $icon }} fs-5"></i>
    </div>
    <h3 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $title }}</h3>
    <p class="small mb-0 mx-auto" style="max-width: 400px; color: var(--text-secondary);">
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
