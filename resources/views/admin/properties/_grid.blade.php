<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;">
    @forelse($properties as $property)
        <a href="{{ route('admin.properties.show', $property) }}" style="text-decoration:none;color:inherit;background:#FFFFFF;border:1px solid #D3DCE6;border-radius:12px;padding:12px;box-shadow:0 1px 2px rgba(14,21,18,0.04);">
            <div style="height:130px;border-radius:10px;background:repeating-linear-gradient(45deg,#E2E8F0,#E2E8F0 10px,#D3DCE6 10px,#D3DCE6 20px);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                            @if($property->coverUrl())<img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">@endif
                <span style="position:relative;font-family:monospace;font-size:11px;color:#526071;background:#FFFFFF;padding:2px 6px;border-radius:4px;">{{ $property->reference_code }}</span>
                <span style="position:absolute;top:8px;left:8px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge></span>
            </div>
            <div style="font-size:14px;font-weight:600;margin-top:8px;">{{ $property->title }}</div>
            <div style="font-size:12px;color:#526071;">{{ $property->location?->name }}</div>
            @if($property->metaLabel())
                <div style="font-size:12px;color:#526071;margin-top:2px;">{{ $property->metaLabel() }}</div>
            @endif
            <div class="num" style="font-size:15px;font-weight:600;margin-top:4px;">{{ $property->formattedPrice() }}</div>
        </a>
    @empty
        <div style="color:#526071;font-size:13px;">No properties match these filters.</div>
    @endforelse
</div>
