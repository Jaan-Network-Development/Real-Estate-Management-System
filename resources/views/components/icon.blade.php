@props(['name'])
@php
    $paths = [
        'home' => 'M3 11l9-8 9 8M5 10v10h14V10',
        'grid' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
        'plus' => 'M12 5v14M5 12h14',
        'chart' => 'M5 20V11M12 20V4M19 20v-6',
        'menu' => 'M4 7h16M4 12h16M4 17h16',
        'lock' => 'M6 11h12v10H6zM9 11V7a3 3 0 016 0v4',
        'bell' => 'M6 16V10a6 6 0 1112 0v6l2 2H4zM10 21h4',
        'eye' => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6z',
        'share' => 'M7 17L17 7M9 7h8v8',
        'edit' => 'M4 20h4L19 9l-4-4L4 16zM14 6l4 4',
    ];
@endphp
<svg {{ $attributes->merge(['width' => 18, 'height' => 18]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}"/></svg>
