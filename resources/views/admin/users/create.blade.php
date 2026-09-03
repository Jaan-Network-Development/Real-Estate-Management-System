@extends('layouts.admin')

@section('title', 'Add User')

@section('content')
    <x-breadcrumb :items="['Admin', 'Manage', 'Agents & Users', 'Add']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">Add User</h1>

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form')

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Create</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.users.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
