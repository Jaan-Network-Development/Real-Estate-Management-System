@extends('layouts.admin')

@section('title', 'Categories & Amenities')

@section('content')
    <x-breadcrumb :items="['Admin', 'Inventory', 'Categories & Amenities']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 20px;">Categories &amp; Amenities</h1>

    <div style="display:flex;gap:4px;background:#F0F2F1;border-radius:8px;padding:2px;width:fit-content;margin-bottom:20px;">
        <a href="{{ route('admin.categories-amenities.index', ['tab' => 'categories']) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;{{ $tab === 'categories' ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">Categories</a>
        <a href="{{ route('admin.categories-amenities.index', ['tab' => 'amenities']) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;{{ $tab === 'amenities' ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">Amenities</a>
    </div>

    @if($tab === 'categories')
        <x-card style="max-width:520px;margin-bottom:16px;">
            <form method="POST" action="{{ route('admin.categories.store') }}" style="display:flex;gap:10px;">
                @csrf
                <div style="flex:1;"><x-form.input name="name" placeholder="New category name" /></div>
                <x-button variant="primary" type="submit">Add</x-button>
            </form>
        </x-card>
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
                    @forelse($categories as $category)
                        <tr style="border-bottom:1px solid #E3E7E4;">
                            <td style="padding:10px 16px;">{{ $category->name }}</td>
                            <td class="num" style="padding:10px 16px;text-align:right;">{{ $category->properties_count }}</td>
                            <td style="padding:10px 16px;text-align:right;">
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:16px;color:#808B86;">No categories yet.</td></tr>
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
                    @forelse($amenities as $amenity)
                        <tr style="border-bottom:1px solid #E3E7E4;">
                            <td style="padding:10px 16px;">{{ $amenity->name }}</td>
                            <td class="num" style="padding:10px 16px;text-align:right;">{{ $amenity->properties_count }}</td>
                            <td style="padding:10px 16px;text-align:right;">
                                <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}" onsubmit="return confirm('Delete this amenity?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:16px;color:#808B86;">No amenities yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>
    @endif
@endsection
