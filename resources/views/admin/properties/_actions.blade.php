<div class="flex gap-2">
    <a href="{{ route('admin.properties.show', $property) }}" class="circle-btn" aria-label="View {{ $property->title }}"><x-icon name="eye" width="15" height="15" /></a>
    <button type="button" class="circle-btn" data-share="{{ route('admin.properties.show', $property) }}" data-share-title="{{ $property->title }} ({{ $property->reference_code }})" aria-label="Share {{ $property->title }}"><x-icon name="share" width="15" height="15" /></button>
    @if(auth()->user()->hasPermission('properties.manage'))
        <a href="{{ route('admin.properties.edit', $property) }}" class="circle-btn" aria-label="Edit {{ $property->title }}"><x-icon name="edit" width="15" height="15" /></a>
    @endif
</div>
