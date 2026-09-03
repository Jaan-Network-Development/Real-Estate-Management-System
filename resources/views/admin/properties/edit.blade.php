@extends('layouts.admin')

@section('title', 'Edit Property')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Properties', $property->reference_code, 'Edit']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">Edit {{ $property->title }}</h1>

    <form method="POST" action="{{ route('admin.properties.update', $property) }}">
        @csrf
        @method('PUT')
        @include('admin.properties._form')

        <div style="margin-top:20px;display:flex;gap:10px;">
            <x-button variant="primary" type="submit">Save Changes</x-button>
            <x-button variant="secondary" tag="a" href="{{ route('admin.properties.show', $property) }}">Cancel</x-button>
        </div>
    </form>
@endsection
