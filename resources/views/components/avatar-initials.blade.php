@props(['name', 'size' => 28])
@php
    $words = preg_split('/\s+/', trim($name));
    $letters = array_map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)), array_filter($words));
    $initials = implode('', array_slice($letters, 0, 2));
@endphp
<div {{ $attributes->merge(['style' => "width:{$size}px;height:{$size}px;border-radius:999px;background:#E0F2FE;color:#0369A1;font-size:12px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;"]) }}>{{ $initials }}</div>
