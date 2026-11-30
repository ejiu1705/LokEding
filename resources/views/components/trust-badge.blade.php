@props(['tier' => 3])

@php
    $meta = match ((int) $tier) {
        1 => [
            'title' => 'Tier 1: Campus Issued (Gold)',
            'cls' => 'bg-buzz-gold text-espresso-bark',
            'icon' => 'star',
        ],
        2 => [
            'title' => 'Tier 2: Digitally Verified External',
            'cls' => 'bg-amber-honey text-honey-ivory',
            'icon' => 'badge-check',
        ],
        default => [
            'title' => 'Tier 3: Administratively Reviewed',
            'cls' => 'bg-espresso-bark text-honey-cream',
            'icon' => 'document-check',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold tracking-normal '.$meta['cls']]) }}>
    <x-icon :name="$meta['icon']" class="w-3.5 h-3.5 shrink-0" />
    <span>{{ $meta['title'] }}</span>
</span>
