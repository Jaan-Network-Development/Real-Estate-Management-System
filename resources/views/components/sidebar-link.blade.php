@props(['route', 'params' => [], 'active' => null])
@php
    $isActive = $active ?? request()->routeIs($route.'*');
    $style = $isActive
        ? 'height:40px;border-radius:8px;display:flex;align-items:center;gap:10px;padding:0 10px;background:#E8F2EE;color:#0B6B4F;font-size:14px;font-weight:600;text-decoration:none;'
        : 'height:40px;border-radius:8px;display:flex;align-items:center;gap:10px;padding:0 10px;color:#4A5450;font-size:14px;font-weight:500;text-decoration:none;';
@endphp
<a href="{{ route($route, $params) }}" style="{{ $style }}">
    {{ $slot }}
</a>
