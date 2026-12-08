@props(['variant' => 'primary', 'tag' => 'button', 'type' => 'submit'])
@php
    $styles = [
        'primary' => 'background:#111827;color:#FFFFFF;border:none;',
        'secondary' => 'background:#FFFFFF;color:#111827;border:1px solid #94A3B8;',
        'danger' => 'background:#FFFFFF;color:#B42318;border:1px solid #E0948E;',
    ];
    $base = 'height:36px;border-radius:999px;white-space:nowrap;font-size:13px;font-weight:600;padding:0 16px;display:inline-flex;align-items:center;gap:6px;cursor:pointer;text-decoration:none;';
@endphp
@if($tag === 'a')
    <a {{ $attributes->merge(['style' => $base.($styles[$variant] ?? $styles['primary'])]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['style' => $base.($styles[$variant] ?? $styles['primary'])]) }}>{{ $slot }}</button>
@endif
