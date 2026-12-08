@props(['bg' => '#E2E8F0', 'color' => '#526071'])
<span {{ $attributes->merge(['style' => "background:{$bg};color:{$color};font-size:12px;font-weight:600;border-radius:999px;padding:3px 10px;display:inline-block;white-space:nowrap;"]) }}>{{ $slot }}</span>
