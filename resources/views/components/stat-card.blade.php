@props([
    'label',
    'value' => 0,
    'icon' => 'bi-award',
    'tone' => 'slate',
    'hint' => null,
    'delay' => 0,
])

<div class="lok-stat-card tone-{{ $tone }} h-100" data-reveal data-reveal-delay="{{ $delay }}">
    <div class="d-flex align-items-start justify-content-between gap-2">
        <div class="min-w-0">
            <div class="text-secondary small fw-semibold mb-1">{{ $label }}</div>
            <div class="fs-3 fw-bold font-mono-tabular lh-sm text-dark" data-count-to="{{ (int) $value }}">
                {{ number_format((int) $value, 0, ',', '.') }}
            </div>
            @if ($hint)
                <div class="mt-1" style="font-size: 0.76rem; color: var(--text-muted);">{{ $hint }}</div>
            @endif
        </div>
        <div class="lok-stat-icon">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
