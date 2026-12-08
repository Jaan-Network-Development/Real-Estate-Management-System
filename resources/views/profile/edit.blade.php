@extends(auth()->user()->isSuperAdmin() ? 'layouts.platform' : 'layouts.admin')

@section('title', 'Profile')

@section('content')
    <x-page-header title="Profile" subtitle="Your account details, password and sign-in security." />

    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-2">
        <div class="glass p-5 lg:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="glass p-5 lg:p-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="glass p-5 lg:p-6">
            @include('profile.partials.mfa-form')
        </div>
        <div class="glass p-5 lg:p-6">
            @include('profile.partials.sessions-form')
        </div>
        <div class="glass p-5 lg:p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
