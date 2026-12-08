@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <x-page-header title="Customers" :crumbs="['Admin', 'Sales', 'Customers']">
        <x-button variant="primary" tag="a" href="{{ route('admin.customers.create') }}">+ Add Customer</x-button>
    </x-page-header>

    <form method="GET" style="margin-bottom:16px;max-width:360px;">
        <x-form.input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email or phone…" />
    </form>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Email</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Phone</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Bookings</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:10px 16px;display:flex;align-items:center;gap:10px;">
                            <x-avatar-initials :name="$customer->name" :size="24" />
                            {{ $customer->name }}
                        </td>
                        <td style="padding:10px 16px;color:#334155;">{{ $customer->email ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ $customer->phone }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $customer->bookings_count }}</td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="pill-action" style="color:#526071;">Edit</a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" data-confirm="Delete this customer? Their bookings will also be removed.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="pill-action" style="color:#B42318;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px;color:#526071;">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">{{ $customers->links() }}</div>
@endsection
