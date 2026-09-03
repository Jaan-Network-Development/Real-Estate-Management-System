@extends('layouts.admin')

@section('title', 'Import Properties')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Properties', 'CSV Import']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">CSV Import</h1>

    <x-card style="max-width:640px;">
        <div style="font-size:13px;color:#4A5450;margin-bottom:16px;line-height:1.6;">
            Upload a CSV with a header row: <code>title,type,location,size_value,size_unit,price,status,bedrooms,bathrooms,listed_date</code>.
            <br>Accepted <code>type</code>: house, land, apartment, commercial. Accepted <code>status</code>: available, reserved, sold, draft.
        </div>

        <form method="POST" action="{{ route('admin.properties.import.store') }}" enctype="multipart/form-data">
            @csrf
            <x-form.label for="csv">CSV file</x-form.label>
            <input type="file" name="csv" id="csv" accept=".csv,text/csv" style="width:100%;font-size:13px;">
            @error('csv')
                <div style="color:#B42318;font-size:12px;margin-top:4px;">{{ $message }}</div>
            @enderror

            <div style="margin-top:20px;display:flex;gap:10px;">
                <x-button variant="primary" type="submit">Import</x-button>
                <x-button variant="secondary" tag="a" href="{{ route('admin.properties.index') }}">Cancel</x-button>
            </div>
        </form>
    </x-card>
@endsection
