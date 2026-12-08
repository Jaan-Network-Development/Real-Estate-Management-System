@extends('layouts.platform')
@section('title', $agency->name)
@section('content')
    <x-page-header :title="($agency->name)" />
    <x-card style="max-width:520px;">
        <form method="POST" action="{{ route('platform.agencies.update', $agency) }}">
            @csrf @method('PUT')
            @include('platform.agencies._form')
            <div style="margin-top:20px;"><x-button type="submit">Save</x-button></div>
        </form>
    </x-card>
    <x-card style="max-width:520px;margin-top:20px;">
        <strong>Administrators</strong>
        @foreach($admins as $admin)
            <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:space-between;margin-top:10px;font-size:13px;overflow-wrap:anywhere;">
                <span>{{ $admin->name }} · {{ $admin->email }}</span>
                <form method="POST" action="{{ route('platform.agencies.reset-mfa', [$agency, $admin->id]) }}" data-confirm="Reset this administrator's authenticator? Verify their identity first.">
                    @csrf<button type="submit" style="background:none;border:none;color:#B42318;cursor:pointer;">Reset MFA</button>
                </form>
            </div>
        @endforeach
    </x-card>
@endsection
