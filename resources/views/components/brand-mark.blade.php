@props(['size' => 36, 'light' => false, 'compact' => false])

<span {{ $attributes->merge(['class' => 'lok-brand-mark d-inline-flex align-items-center text-decoration-none min-w-0 mw-100']) }} style="gap: 0.55rem;">
    <svg class="lok-brand-svg flex-shrink-0" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="36" height="36" rx="8" fill="{{ $light ? '#2B4963' : '#0B1326' }}" />
        <rect x="1" y="1" width="34" height="34" rx="7" stroke="#5B93A4" stroke-opacity="0.65" stroke-width="1.2" />
        <path d="M10 10H14.5V22.5H23V26.5H10V10Z" fill="#D0EBE2" />
        <path d="M19 10H26V14H19V10Z" fill="#5B93A4" />
        <circle cx="23.5" cy="18.5" r="2.4" fill="#FFFFFF" />
    </svg>
    <span class="lok-brand-text d-flex flex-column min-w-0 overflow-hidden {{ $compact ? 'lok-sidebar-label' : '' }}" style="gap: 2px; line-height: 1.2;">
        <span class="fw-bold text-truncate" style="font-size: 1.04rem; line-height: 1.15; letter-spacing: -0.02em; color: {{ $light ? '#FFFFFF' : '#0B1326' }};">
            LokEding
        </span>
        <span class="fw-semibold text-truncate" style="font-size: {{ $compact ? '0.6rem' : '0.66rem' }}; line-height: 1.15; letter-spacing: 0.01em; color: {{ $light ? '#D0EBE2' : '#437686' }};">
            Institut Teknologi Bangkalan
        </span>
    </span>
</span>
