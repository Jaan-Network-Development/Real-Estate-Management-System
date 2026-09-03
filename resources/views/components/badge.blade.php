@props(['bg' => '#F0F2F1', 'color' => '#808B86'])
<span {{ $attributes->merge(['style' => "background:{$bg};color:{$color};font-size:12px;font-weight:600;border-radius:999px;padding:3px 10px;display:inline-block;white-space:nowrap;"]) }}>{{ $slot }}</span>
