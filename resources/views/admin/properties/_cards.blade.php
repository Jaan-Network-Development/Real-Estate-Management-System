<div class="flex flex-col gap-3">
    @forelse($properties as $property)
        <div class="glass p-4">
            <div class="flex items-start gap-3">
                @include('admin.properties._type-icon')
                <a href="{{ route('admin.properties.show', $property) }}" style="flex:1;min-width:0;">
                    <div style="font-size:14px;font-weight:700;">{{ $property->title }}</div>
                    <div style="font-size:12px;color:#526071;">{{ $property->reference_code }} · {{ $property->sizeLabel() }}{{ $property->agent ? ' · '.$property->agent->name : '' }}</div>
                </a>
                <x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ $property->status === 'sold' ? '' : '✓ ' }}{{ ucfirst($property->status) }}</x-badge>
            </div>
            <div class="flex items-center justify-between gap-2" style="margin-top:12px;">
                @include('admin.properties._actions')
                <strong class="num" style="font-size:15px;">{{ $property->formattedPrice() }}</strong>
            </div>
        </div>
    @empty
        <div class="glass p-4" style="color:#526071;font-size:13px;">No properties match these filters.</div>
    @endforelse
</div>
