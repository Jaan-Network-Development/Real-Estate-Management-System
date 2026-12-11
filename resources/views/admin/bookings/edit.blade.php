@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('content')
    <x-page-header :title="'Edit Booking — ' . ($booking->customer->name)" :crumbs="['Admin', 'Sales', 'Bookings', 'Edit']" />

    <div style="max-width:640px;margin-bottom:16px;">
        @include('partials.owner-card', ['property' => $booking->property])
    </div>

    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf
        @method('PUT')

        <x-card style="max-width:640px;">
            <x-form.label for="property_id" required>Property</x-form.label>
            <x-form.select name="property_id" :value="$booking->property_id" :options="$properties->pluck('title', 'id')" />

            <div style="margin-top:16px;">
                <x-form.label for="agent_id">Agent</x-form.label>
                <x-form.select name="agent_id" :value="$booking->agent_id" placeholder="— Unassigned —" :options="$agents->pluck('name', 'id')" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="scheduled_at" required>Date &amp; time</x-form.label>
                <x-form.input type="datetime-local" name="scheduled_at" :value="$booking->scheduled_at->format('Y-m-d\TH:i')" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="margin-top:16px;">
                <div>
                    <x-form.label for="channel" required>Channel</x-form.label>
                    <x-form.select name="channel" :value="$booking->channel" :options="['app' => 'App', 'portal' => 'Portal', 'phone' => 'Phone']" />
                </div>
                <div>
                    <x-form.label for="status" required>Status</x-form.label>
                    <x-form.select name="status" :value="$booking->status" :options="['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'noshow' => 'No-show']" />
                </div>
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="notes">Comments</x-form.label>
                <x-form.textarea name="notes" :rows="3">{{ $booking->notes }}</x-form.textarea>
            </div>
        </x-card>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <x-button variant="primary" type="submit">Save Changes</x-button>
            <x-button variant="secondary" tag="a" href="{{ route('admin.bookings.index') }}">Cancel</x-button>
        </div>
    </form>
@endsection
