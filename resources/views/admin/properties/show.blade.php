@extends('layouts.admin')

@section('title', $property->title)

@section('content')
    <x-page-header :title="$property->title" :crumbs="['Admin', 'Inventory', 'Properties', $property->reference_code]" :subtitle="$property->reference_code.' · '.$property->location?->name">
            <x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge>
            <x-button variant="secondary" tag="a" href="{{ route('admin.properties.edit', $property) }}">Edit</x-button>
            <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" data-confirm="Delete this property? This cannot be undone.">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit">Delete</x-button>
            </form>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-4">
        <div style="display:flex;flex-direction:column;gap:16px;">
            <x-card>
                <div style="height:220px;border-radius:10px;background:repeating-linear-gradient(45deg,#E2E8F0,#E2E8F0 10px,#D3DCE6 10px,#D3DCE6 20px);display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                    <span style="font-family:monospace;font-size:12px;color:#526071;background:#FFFFFF;padding:4px 8px;border-radius:4px;">photo: {{ strtolower($property->type) }}</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4" style="margin-bottom:16px;">
                    <div>
                        <div style="font-size:11px;color:#526071;text-transform:uppercase;letter-spacing:0.04em;">Price</div>
                        <div class="num" style="font-size:16px;font-weight:600;margin-top:2px;">{{ $property->fullPrice() }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#526071;text-transform:uppercase;letter-spacing:0.04em;">Type</div>
                        <div style="font-size:16px;font-weight:600;margin-top:2px;">{{ ucfirst($property->type) }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#526071;text-transform:uppercase;letter-spacing:0.04em;">Size</div>
                        <div style="font-size:16px;font-weight:600;margin-top:2px;">{{ $property->sizeLabel() }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#526071;text-transform:uppercase;letter-spacing:0.04em;">Listed</div>
                        <div style="font-size:16px;font-weight:600;margin-top:2px;">{{ $property->listed_date->format('j M Y') }}</div>
                    </div>
                </div>

                @if($property->metaLabel())
                    <div style="font-size:13px;color:#334155;margin-bottom:16px;">{{ $property->metaLabel() }}</div>
                @endif

                @if($property->description)
                    <div style="font-size:13px;color:#334155;line-height:1.6;">{{ $property->description }}</div>
                @endif
            </x-card>

            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Bookings for this property</div>
                @forelse($property->bookings as $booking)
                    <div style="display:flex;align-items:center;justify-content:between;gap:12px;padding:10px 0;border-bottom:1px solid #D3DCE6;">
                        <div style="flex:1;">
                            <div style="font-size:13px;font-weight:600;">{{ $booking->customer->name }}</div>
                            <div style="font-size:12px;color:#526071;">{{ $booking->scheduled_at->format('d M, H:i') }}</div>
                        </div>
                        <x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge>
                    </div>
                @empty
                    <div style="color:#526071;font-size:13px;">No bookings yet.</div>
                @endforelse
            </x-card>
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            @include('partials.owner-card')

            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Agent</div>
                @if($property->agent)
                    <div style="display:flex;align-items:center;gap:10px;">
                        <x-avatar-initials :name="$property->agent->name" :size="32" />
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $property->agent->name }}</div>
                            <div style="font-size:12px;color:#526071;">{{ $property->agent->email }}</div>
                        </div>
                    </div>
                @else
                    <div style="color:#526071;font-size:13px;">Unassigned</div>
                @endif
            </x-card>

            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Categories</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @forelse($property->categories as $category)
                        <x-badge>{{ $category->name }}</x-badge>
                    @empty
                        <div style="color:#526071;font-size:13px;">None</div>
                    @endforelse
                </div>
            </x-card>

            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Amenities</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @forelse($property->amenities as $amenity)
                        <x-badge>{{ $amenity->name }}</x-badge>
                    @empty
                        <div style="color:#526071;font-size:13px;">None</div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
