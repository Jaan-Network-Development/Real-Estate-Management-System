@extends('layouts.admin')

@section('title', 'Properties')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Properties']" />
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Properties</h1>
            <div style="font-size:13px;color:#808B86;margin-top:4px;">{{ number_format($properties->total()) }} properties</div>
        </div>
        <div style="display:flex;gap:10px;">
            <x-button variant="secondary" tag="a" href="{{ route('admin.properties.import') }}">Import CSV</x-button>
            <x-button variant="primary" tag="a" href="{{ route('admin.properties.create') }}">+ Add Property</x-button>
        </div>
    </div>

    <form method="GET" style="margin-bottom:16px;">
        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:12px;">
            <div style="flex:1;min-width:240px;">
                <x-form.input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search by title or reference…" />
            </div>
            <x-form.select name="type" placeholder="Type: All" :value="$filters['type'] ?? ''" :options="['house' => 'House', 'land' => 'Land', 'apartment' => 'Apartment', 'commercial' => 'Commercial']" style="width:150px;" />
            <x-form.select name="status" placeholder="Status: All" :value="$filters['status'] ?? ''" :options="['available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold', 'draft' => 'Draft']" style="width:150px;" />
            <x-form.select name="location_id" placeholder="Location: All" :value="$filters['location_id'] ?? ''" :options="$locations->pluck('name', 'id')" style="width:170px;" />
            <x-form.select name="agent_id" placeholder="Agent: All" :value="$filters['agent_id'] ?? ''" :options="$agents->pluck('name', 'id')" style="width:170px;" />
            <x-button variant="secondary" type="submit">Filter</x-button>
            @if(array_filter($filters))
                <x-button variant="secondary" tag="a" href="{{ route('admin.properties.index') }}">Clear</x-button>
            @endif
        </div>

        <div style="display:flex;gap:4px;background:#F0F2F1;border-radius:8px;padding:2px;width:fit-content;">
            <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;{{ $view === 'table' ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">Table</a>
            <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;{{ $view === 'grid' ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">Grid</a>
        </div>
    </form>

    @if($view === 'grid')
        @include('admin.properties._grid')
    @else
        @include('admin.properties._table')
    @endif

    <div style="margin-top:20px;">
        {{ $properties->links() }}
    </div>
@endsection
