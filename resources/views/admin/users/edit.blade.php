@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <x-page-header :title="'Edit ' . ($user->name)" :crumbs="['Admin', 'Manage', 'Agents & Users', 'Edit']" />

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form')

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Save Changes</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.users.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
