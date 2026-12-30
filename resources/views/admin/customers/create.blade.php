@extends('layouts.admin')

@section('title', 'Add Customer')

@section('content')
    <x-page-header title="Add Customer" :crumbs="['Admin', 'Sales', 'Customers', 'Add']" />

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf
            <x-form.label for="name" required>Name</x-form.label>
            <x-form.input name="name" :value="$customer->name" required />

            <div style="margin-top:16px;">
                <x-form.label for="phone" required>Phone</x-form.label>
                <x-form.input name="phone" :value="$customer->phone" required />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="email">Email (optional)</x-form.label>
                <x-form.input type="email" name="email" :value="$customer->email" />
            </div>
                @include('admin.customers._lead_fields')


            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Create</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.customers.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
