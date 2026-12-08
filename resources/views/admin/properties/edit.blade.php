@extends('layouts.admin')

@section('title', 'Edit Property')

@section('content')
    <x-page-header :title="'Edit ' . ($property->title)" :crumbs="['Admin', 'Inventory', 'Properties', $property->reference_code, 'Edit']" />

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
