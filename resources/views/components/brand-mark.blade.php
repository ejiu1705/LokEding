@props(['size' => 34, 'light' => false])

<span class="d-inline-flex align-items-center gap-2 text-decoration-none">
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="36" height="36" rx="7" fill="{{ $light ? '#2B4963' : '#0B1326' }}" />
        <rect x="1" y="1" width="34" height="34" rx="6" stroke="#5B93A4" stroke-opacity="0.55" />
        <path d="M10 10H14.5V22.5H23V26.5H10V10Z" fill="#D0EBE2" />
        <path d="M19 10H26V14H19V10Z" fill="#5B93A4" />
        <circle cx="24" cy="18.5" r="2.5" fill="#FFFFFF" />
    </svg>
    <span class="d-flex flex-column lh-1">
        <span class="fw-bold tracking-tight" style="font-size: 1.05rem; color: {{ $light ? '#FFFFFF' : '#0B1326' }};">
            LokEding
        </span>
        <span class="font-mono-tabular" style="font-size: 0.64rem; letter-spacing: 0.08em; color: {{ $light ? '#D0EBE2' : '#5B93A4' }};">
            ITB · BANGKALAN
        </span>
    </span>
</span>
