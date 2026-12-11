@extends('layouts.admin')

@section('title', 'New Booking')

@section('content')
    <x-page-header title="New Booking" :crumbs="['Admin', 'Sales', 'Bookings', 'New Booking']" />

    <form method="POST" action="{{ route('admin.bookings.store') }}" x-data="{ newCustomer: false }">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <x-card>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <x-form.label required>Customer</x-form.label>
                    <button type="button" @click="newCustomer = !newCustomer" style="font-size:12px;color:#0369A1;background:none;border:none;cursor:pointer;font-weight:600;" x-text="newCustomer ? 'Choose existing customer' : '+ New customer'"></button>
                </div>

                <div x-show="!newCustomer">
                    <x-form.select name="customer_id" placeholder="— Select customer —" :options="$customers->pluck('name', 'id')" />
                </div>
                <div x-show="newCustomer" x-cloak style="display:flex;flex-direction:column;gap:12px;">
                    <div>
                        <x-form.label for="new_customer_name" required>Name</x-form.label>
                        <x-form.input name="new_customer_name" />
                    </div>
                    <div>
                        <x-form.label for="new_customer_phone" required>Phone</x-form.label>
                        <x-form.input name="new_customer_phone" />
                    </div>
                    <div>
                        <x-form.label for="new_customer_email">Email (optional)</x-form.label>
                        <x-form.input type="email" name="new_customer_email" />
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-form.label for="property_id" required>Property</x-form.label>
                <x-form.select name="property_id" placeholder="— Select property —" :options="$properties->pluck('title', 'id')" />

                <div style="margin-top:16px;">
                    <x-form.label for="agent_id">Agent</x-form.label>
                    <x-form.select name="agent_id" placeholder="— Unassigned —" :options="$agents->pluck('name', 'id')" />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label for="scheduled_at" required>Date &amp; time</x-form.label>
                    <x-form.input type="datetime-local" name="scheduled_at" :value="now()->format('Y-m-d\TH:i')" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="margin-top:16px;">
                    <div>
                        <x-form.label for="channel" required>Channel</x-form.label>
                        <x-form.select name="channel" value="app" :options="['app' => 'App', 'portal' => 'Portal', 'phone' => 'Phone']" />
                    </div>
                    <div>
                        <x-form.label for="status" required>Status</x-form.label>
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
