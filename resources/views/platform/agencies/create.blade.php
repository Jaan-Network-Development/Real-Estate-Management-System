@extends('layouts.platform')
@section('title', 'Add agency')
@section('content')
    <x-page-header title="Add agency" />
    <x-card style="max-width:520px;">
        <form method="POST" action="{{ route('platform.agencies.store') }}">
            @csrf
            @include('platform.agencies._form')
            <div style="margin-top:16px;"><x-form.label for="admin_name" required>Agency admin name</x-form.label><x-form.input name="admin_name" required /></div>
            <div style="margin-top:16px;"><x-form.label for="admin_email" required>Agency admin email</x-form.label><x-form.input type="email" name="admin_email" required /></div>
            <div style="margin-top:20px;"><x-button type="submit">Create agency</x-button></div>
        </form>
    </x-card>
@endsection
