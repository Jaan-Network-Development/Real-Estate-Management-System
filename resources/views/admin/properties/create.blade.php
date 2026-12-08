@extends('layouts.admin')

@section('title', 'Add Property')

@section('content')
    <x-page-header title="Add Property" :crumbs="['Admin', 'Inventory', 'Properties', 'Add Property']" />

    <form method="POST" action="{{ route('admin.properties.store') }}">
        @csrf
        @include('admin.properties._form')

        <div style="margin-top:20px;display:flex;gap:10px;">
            <x-button variant="primary" type="submit">Create Property</x-button>
            <x-button variant="secondary" tag="a" href="{{ route('admin.properties.index') }}">Cancel</x-button>
        </div>
    </form>
@endsection
