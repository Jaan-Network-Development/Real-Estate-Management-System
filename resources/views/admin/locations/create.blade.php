@extends('layouts.admin')

@section('title', 'Add Location')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Locations', 'Add']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">Add Location</h1>

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.locations.store') }}">
            @csrf
            <x-form.label for="name">Name</x-form.label>
            <x-form.input name="name" :value="$location->name" required />

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Create</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.locations.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
