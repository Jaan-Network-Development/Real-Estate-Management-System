@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Customers']" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Customers</h1>
        <x-button variant="primary" tag="a" href="{{ route('admin.customers.create') }}">+ Add Customer</x-button>
    </div>

    <form method="GET" style="margin-bottom:16px;max-width:360px;">
        <x-form.input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email or phone…" />
    </form>

    <x-card style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Email</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Phone</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Bookings</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:10px 16px;display:flex;align-items:center;gap:10px;">
                            <x-avatar-initials :name="$customer->name" :size="24" />
                            {{ $customer->name }}
                        </td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ $customer->email ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ $customer->phone }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $customer->bookings_count }}</td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.customers.edit', $customer) }}" style="color:#808B86;font-size:12px;font-weight:600;text-decoration:none;">Edit</a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer? Their bookings will also be removed.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px;color:#808B86;">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">{{ $customers->links() }}</div>
@endsection
