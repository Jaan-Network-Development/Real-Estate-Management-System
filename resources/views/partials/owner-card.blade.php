<x-card>
    <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Owner &amp; location</div>
    <div style="font-size:13px;color:#334155;line-height:1.8;">
        <div>Location: {{ $property->location?->name ?? '—' }}</div>
        @if($property->map_url)
            <div><a href="{{ $property->map_url }}" target="_blank" rel="noopener noreferrer">Open shared location ↗</a></div>
        @endif
        @if($property->ownerVisibleTo(auth()->user()))
            <div>Owner: {{ $property->owner_name ?? '—' }}</div>
            <div>Number: {{ $property->owner_phone ?? '—' }}</div>
            <div>Address: {{ $property->owner_address ?? '—' }}</div>
        @else
            <div style="color:#526071;">Owner details are restricted to the assigned agent and administrators.</div>
        @endif
    </div>
</x-card>
