@extends('layouts.platform')
@section('title', 'Add agency')
@section('content')
    <h1 style="font-size:24px;font-weight:600;margin:0 0 20px;">Add agency</h1>
    <x-card style="max-width:520px;">
        <form method="POST" action="{{ route('platform.agencies.store') }}">
            @csrf
            @include('platform.agencies._form')
            <div style="margin-top:16px;"><x-form.label for="admin_name">Agency admin name</x-form.label><x-form.input name="admin_name" required /></div>
            <div style="margin-top:16px;"><x-form.label for="admin_email">Agency admin email</x-form.label><x-form.input type="email" name="admin_email" required /></div>
            <div style="margin-top:20px;"><x-button type="submit">Create agency</x-button></div>
        </form>
    </x-card>
@endsection
