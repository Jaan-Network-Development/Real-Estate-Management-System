@extends('layouts.admin')

@section('title', 'Add Customer')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Customers', 'Add']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">Add Customer</h1>

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf
            <x-form.label for="name">Name</x-form.label>
            <x-form.input name="name" :value="$customer->name" required />

            <div style="margin-top:16px;">
                <x-form.label for="phone">Phone</x-form.label>
                <x-form.input name="phone" :value="$customer->phone" required />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="email">Email (optional)</x-form.label>
                <x-form.input type="email" name="email" :value="$customer->email" />
            </div>

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Create</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.customers.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
