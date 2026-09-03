<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;">
    @forelse($properties as $property)
        <a href="{{ route('admin.properties.show', $property) }}" style="text-decoration:none;color:inherit;background:#FFFFFF;border:1px solid #E3E7E4;border-radius:12px;padding:12px;box-shadow:0 1px 2px rgba(14,21,18,0.04);">
            <div style="height:130px;border-radius:10px;background:repeating-linear-gradient(45deg,#F0F2F1,#F0F2F1 10px,#E3E7E4 10px,#E3E7E4 20px);display:flex;align-items:center;justify-content:center;position:relative;">
                <span style="font-family:monospace;font-size:11px;color:#808B86;background:#FFFFFF;padding:2px 6px;border-radius:4px;">{{ $property->reference_code }}</span>
                <span style="position:absolute;top:8px;left:8px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge></span>
            </div>
            <div style="font-size:14px;font-weight:600;margin-top:8px;">{{ $property->title }}</div>
            <div style="font-size:12px;color:#808B86;">{{ $property->location?->name }}</div>
            @if($property->metaLabel())
                <div style="font-size:12px;color:#808B86;margin-top:2px;">{{ $property->metaLabel() }}</div>
            @endif
            <div class="num" style="font-size:15px;font-weight:600;margin-top:4px;">{{ $property->formattedPrice() }}</div>
        </a>
    @empty
        <div style="color:#808B86;font-size:13px;">No properties match these filters.</div>
    @endforelse
</div>
