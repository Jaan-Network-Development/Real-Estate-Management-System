@extends('layouts.admin')

@section('title', 'New Booking')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Bookings', 'New Booking']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 24px;">New Booking</h1>

    <form method="POST" action="{{ route('admin.bookings.store') }}" x-data="{ newCustomer: false }">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <x-card>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <x-form.label>Customer</x-form.label>
                    <button type="button" @click="newCustomer = !newCustomer" style="font-size:12px;color:#0B6B4F;background:none;border:none;cursor:pointer;font-weight:600;" x-text="newCustomer ? 'Choose existing customer' : '+ New customer'"></button>
                </div>

                <div x-show="!newCustomer">
                    <x-form.select name="customer_id" placeholder="— Select customer —" :options="$customers->pluck('name', 'id')" />
                </div>
                <div x-show="newCustomer" x-cloak style="display:flex;flex-direction:column;gap:12px;">
                    <div>
                        <x-form.label for="new_customer_name">Name</x-form.label>
                        <x-form.input name="new_customer_name" />
                    </div>
                    <div>
                        <x-form.label for="new_customer_phone">Phone</x-form.label>
                        <x-form.input name="new_customer_phone" />
                    </div>
                    <div>
                        <x-form.label for="new_customer_email">Email (optional)</x-form.label>
                        <x-form.input type="email" name="new_customer_email" />
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-form.label for="property_id">Property</x-form.label>
                <x-form.select name="property_id" placeholder="— Select property —" :options="$properties->pluck('title', 'id')" />

                <div style="margin-top:16px;">
                    <x-form.label for="agent_id">Agent</x-form.label>
                    <x-form.select name="agent_id" placeholder="— Unassigned —" :options="$agents->pluck('name', 'id')" />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label for="scheduled_at">Date &amp; time</x-form.label>
                    <x-form.input type="datetime-local" name="scheduled_at" :value="now()->format('Y-m-d\TH:i')" />
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;">
                    <div>
                        <x-form.label for="channel">Channel</x-form.label>
                        <x-form.select name="channel" value="app" :options="['app' => 'App', 'portal' => 'Portal', 'phone' => 'Phone']" />
                    </div>
                    <div>
                        <x-form.label for="status">Status</x-form.label>
                        <x-form.select name="status" value="pending" :options="['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'noshow' => 'No-show']" />
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <x-form.label for="notes">Notes</x-form.label>
                    <x-form.textarea name="notes" :rows="3" />
                </div>
            </x-card>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <x-button variant="primary" type="submit">Create Booking</x-button>
            <x-button variant="secondary" tag="a" href="{{ route('admin.bookings.index') }}">Cancel</x-button>
        </div>
    </form>
@endsection
