@props(['variant' => 'primary', 'tag' => 'button', 'type' => 'submit'])
@php
    $styles = [
        'primary' => 'background:#0B6B4F;color:#FFFFFF;border:none;',
        'secondary' => 'background:#FFFFFF;color:#0E1512;border:1px solid #E3E7E4;',
        'danger' => 'background:#FFFFFF;color:#B42318;border:1px solid #E3E7E4;',
    ];
    $base = 'height:36px;border-radius:8px;font-size:13px;font-weight:600;padding:0 16px;display:inline-flex;align-items:center;gap:6px;cursor:pointer;text-decoration:none;';
@endphp
@if($tag === 'a')
    <a {{ $attributes->merge(['style' => $base.($styles[$variant] ?? $styles['primary'])]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['style' => $base.($styles[$variant] ?? $styles['primary'])]) }}>{{ $slot }}</button>
@endif
