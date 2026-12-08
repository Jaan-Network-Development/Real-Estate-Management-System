@extends('layouts.admin')

@section('title', 'Categories & Amenities')

@section('content')
    <x-page-header title="Categories & Amenities" :crumbs="['Admin', 'Inventory', 'Categories & Amenities']" />

    <div style="display:flex;gap:4px;background:rgba(255,255,255,0.7);border-radius:22px;padding:3px;width:fit-content;margin-bottom:20px;">
        <a href="{{ route('admin.categories-amenities.index', ['tab' => 'categories']) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;{{ $tab === 'categories' ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">Categories</a>
        <a href="{{ route('admin.categories-amenities.index', ['tab' => 'amenities']) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;{{ $tab === 'amenities' ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">Amenities</a>
    </div>

    @if($tab === 'categories')
        <x-card style="max-width:520px;margin-bottom:16px;">
            <form method="POST" action="{{ route('admin.categories.store') }}" style="display:flex;gap:10px;">
                @csrf
                <div style="flex:1;"><x-form.input name="name" placeholder="New category name" /></div>
                <x-button variant="primary" type="submit">Add</x-button>
            </form>
        </x-card>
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
                    @forelse($categories as $category)
                        <tr style="border-bottom:1px solid #D3DCE6;">
                            <td style="padding:10px 16px;">{{ $category->name }}</td>
                            <td class="num" style="padding:10px 16px;text-align:right;">{{ $category->properties_count }}</td>
                            <td style="padding:10px 16px;text-align:right;">
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="pill-action" style="color:#B42318;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:16px;color:#526071;">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>
    @else
        <x-card style="max-width:520px;margin-bottom:16px;">
            <form method="POST" action="{{ route('admin.amenities.store') }}" style="display:flex;gap:10px;">
                @csrf
                <div style="flex:1;"><x-form.input name="name" placeholder="New amenity name" /></div>
                <x-button variant="primary" type="submit">Add</x-button>
            </form>
        </x-card>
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
                    @forelse($amenities as $amenity)
                        <tr style="border-bottom:1px solid #D3DCE6;">
                            <td style="padding:10px 16px;">{{ $amenity->name }}</td>
                            <td class="num" style="padding:10px 16px;text-align:right;">{{ $amenity->properties_count }}</td>
                            <td style="padding:10px 16px;text-align:right;">
                                <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}" data-confirm="Delete this amenity?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="pill-action" style="color:#B42318;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:16px;color:#526071;">No amenities yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>
    @endif
@endsection
