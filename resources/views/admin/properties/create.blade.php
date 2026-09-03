@extends('layouts.admin')

@section('title', 'Add Property')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Properties', 'Add Property']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">Add Property</h1>

    <form method="POST" action="{{ route('admin.properties.store') }}">
        @csrf
        @include('admin.properties._form')

        <div style="margin-top:20px;display:flex;gap:10px;">
            <x-button variant="primary" type="submit">Create Property</x-button>
            <x-button variant="secondary" tag="a" href="{{ route('admin.properties.index') }}">Cancel</x-button>
        </div>
    </form>
@endsection
