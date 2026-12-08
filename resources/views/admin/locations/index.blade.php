@extends('layouts.admin')

@section('title', 'Locations')

@section('content')
    <x-page-header title="Locations" :crumbs="['Admin', 'Inventory', 'Locations']">
        <x-button variant="primary" tag="a" href="{{ route('admin.locations.create') }}">+ Add Location</x-button>
    </x-page-header>

    <x-card class="table-scroll" style="padding:0;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Properties</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $location)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:10px 16px;">{{ $location->name }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $location->properties_count }}</td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.locations.edit', $location) }}" class="pill-action" style="color:#526071;">Edit</a>
                                <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" data-confirm="Delete this location?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="pill-action" style="color:#B42318;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="padding:16px;color:#526071;">No locations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
@endsection
