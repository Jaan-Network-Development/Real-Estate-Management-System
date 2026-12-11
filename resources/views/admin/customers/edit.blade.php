@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
    <x-page-header title="Edit Customer" :crumbs="['Admin', 'Sales', 'Customers', 'Edit']" />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <x-card>
            <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
                @csrf
                @method('PUT')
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

                <div style="margin-top:20px;display:flex;gap:10px;">
                    <x-button variant="primary" type="submit">Save Changes</x-button>
                    <x-button variant="secondary" tag="a" href="{{ route('admin.customers.index') }}">Cancel</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Booking history</div>
            @forelse($customer->bookings as $booking)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #D3DCE6;">
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $booking->property->title }}</div>
                        <div style="font-size:12px;color:#526071;">{{ $booking->scheduled_at->format('d M Y, H:i') }}</div>
                    </div>
                    <x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge>
                </div>
            @empty
                <div style="color:#526071;font-size:13px;">No bookings yet.</div>
            @endforelse
        </x-card>
    </div>

    @include('admin.customers._requirements')
@endsection
