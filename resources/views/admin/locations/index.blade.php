@extends('layouts.admin')

@section('title', 'Locations')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Locations']" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Locations</h1>
        <x-button variant="primary" tag="a" href="{{ route('admin.locations.create') }}">+ Add Location</x-button>
    </div>

    <x-card style="padding:0;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Properties</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $location)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:10px 16px;">{{ $location->name }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $location->properties_count }}</td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.locations.edit', $location) }}" style="color:#808B86;font-size:12px;font-weight:600;text-decoration:none;">Edit</a>
                                <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" onsubmit="return confirm('Delete this location?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="padding:16px;color:#808B86;">No locations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
@endsection
