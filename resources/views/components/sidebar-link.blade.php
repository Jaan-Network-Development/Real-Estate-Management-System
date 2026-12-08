@props(['route', 'params' => [], 'active' => null])
@php
    $isActive = $active ?? request()->routeIs($route.'*');
    $style = $isActive
        ? 'height:40px;border-radius:999px;display:flex;align-items:center;gap:10px;padding:0 16px;background:#111827;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none;'
        : 'height:40px;border-radius:999px;display:flex;align-items:center;gap:10px;padding:0 16px;color:#334155;font-size:14px;font-weight:500;text-decoration:none;';
@endphp
<a href="{{ route($route, $params) }}" style="{{ $style }}">
    {{ $slot }}
</a>
