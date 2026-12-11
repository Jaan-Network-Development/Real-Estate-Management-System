@extends('layouts.admin')

@section('title', 'Edit Location')

@section('content')
    <x-page-header title="Edit Location" :crumbs="['Admin', 'Inventory', 'Locations', 'Edit']" />

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.locations.update', $location) }}">
            @csrf
            @method('PUT')
            <x-form.label for="name" required>Name</x-form.label>
            <x-form.input name="name" :value="$location->name" required />

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Save Changes</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.locations.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
