@props(['label'])
<x-card {{ $attributes }}>
    <div style="font-size:11px;font-weight:600;letter-spacing:0.06em;text-transform:uppercase;color:#808B86;margin-bottom:8px;">{{ $label }}</div>
    {{ $slot }}
</x-card>
