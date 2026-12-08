@extends('layouts.admin')

@section('title', 'Properties')

@section('content')
    <div class="glass flex flex-wrap items-center justify-between gap-3 p-4" style="margin-bottom:12px;">
        <div class="flex items-center gap-3">
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:700;margin:0;">Properties</h1>
            <x-badge bg="#ECFCCB" color="#4D7C0F">{{ number_format($properties->total()) }} listings</x-badge>
        </div>
        @if(auth()->user()->hasPermission('properties.manage'))
            <div class="flex gap-2">
                <x-button variant="secondary" tag="a" href="{{ route('admin.properties.import') }}">Import CSV</x-button>
                <x-button variant="primary" tag="a" href="{{ route('admin.properties.create') }}">+ Add Property</x-button>
            </div>
        @endif
    </div>

    <form method="GET" style="margin-bottom:12px;">
        <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
        <input type="hidden" name="view" value="{{ $view }}">
        <div class="md:hidden" style="margin-bottom:10px;">
            <x-form.input type="search" name="q" :value="$filters['q'] ?? ''" placeholder="Search properties, REF…" aria-label="Search properties" style="height:44px;" />
        </div>
        @if(! empty($filters['q']))
            <div class="hidden md:block" style="font-size:12px;color:#334155;margin-bottom:8px;">Results for “{{ $filters['q'] }}”</div>
        @endif

        <div class="flex gap-2 overflow-x-auto pb-1">
            @foreach(['' => 'All', 'available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold', 'draft' => 'Draft'] as $key => $label)
                @php $active = ($filters['status'] ?? '') === $key; @endphp
                <a href="{{ request()->fullUrlWithQuery(['status' => $key ?: null, 'page' => null]) }}" @class(['chip', 'chip-active' => $active]) @if($active) aria-current="true" @endif>{{ $label }} {{ $key === '' ? $statusCounts->sum() : $statusCounts->get($key, 0) }}</a>
            @endforeach
        </div>

        <div class="filter-bar flex flex-wrap items-center gap-2" style="margin-top:8px;">
            <x-form.select name="type" data-autosubmit aria-label="Type" placeholder="Type: All" :value="$filters['type'] ?? ''" :options="['house' => 'House', 'land' => 'Land', 'apartment' => 'Apartment', 'condominium' => 'Condominium', 'villa' => 'Villa', 'commercial' => 'Commercial']" style="width:150px;" />
            <x-form.select name="location_id" data-autosubmit aria-label="Location" placeholder="Location: All" :value="$filters['location_id'] ?? ''" :options="$locations->pluck('name', 'id')" style="width:170px;" />
            <x-form.select name="agent_id" data-autosubmit aria-label="Agent" placeholder="Agent: All" :value="$filters['agent_id'] ?? ''" :options="$agents->pluck('name', 'id')" style="width:170px;" />
            <x-form.select name="sort" data-autosubmit aria-label="Sort" :value="$sort" :options="['' => 'Sort: Latest', 'price_high' => 'Price: high to low', 'price_low' => 'Price: low to high']" style="width:190px;" />
            @if(array_filter($filters))
                <a href="{{ route('admin.properties.index') }}" class="chip">Clear</a>
            @endif
            <a href="{{ request()->fullUrlWithQuery(['view' => $view === 'grid' ? 'table' : 'grid']) }}" class="chip hidden md:inline-flex" style="margin-left:auto;">{{ $view === 'grid' ? 'Table view' : 'Grid view' }}</a>
        </div>
    </form>

    @if($view === 'grid')
        <div class="hidden md:block">@include('admin.properties._grid')</div>
    @else
        <div class="hidden md:block">@include('admin.properties._table')</div>
    @endif
    <div class="md:hidden">@include('admin.properties._cards')</div>

    <div style="margin-top:20px;">
        {{ $properties->links() }}
    </div>
@endsection
