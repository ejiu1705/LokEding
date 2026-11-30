@props(['status' => 'menunggu'])

@php
    $config = match ($status) {
        'disetujui' => ['class' => 'lok-badge-disetujui', 'icon' => 'bi-patch-check-fill', 'label' => 'Disetujui'],
        'ditolak' => ['class' => 'lok-badge-ditolak', 'icon' => 'bi-x-octagon-fill', 'label' => 'Ditolak'],
        default => ['class' => 'lok-badge-menunggu', 'icon' => 'bi-hourglass-split', 'label' => 'Menunggu'],
    };
@endphp

<span {{ $attributes->merge(['class' => 'lok-badge ' . $config['class']]) }}>
    <i class="bi {{ $config['icon'] }}"></i>
    <span>{{ $config['label'] }}</span>
</span>
