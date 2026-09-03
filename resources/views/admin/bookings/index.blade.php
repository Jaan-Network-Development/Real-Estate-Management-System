@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Bookings']" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Bookings</h1>
        <x-button variant="primary" tag="a" href="{{ route('admin.bookings.create') }}">+ New Booking</x-button>
    </div>

    @php
        $tabs = [
            'all' => 'All',
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'noshow' => 'No-show',
        ];
    @endphp
    <div style="display:flex;gap:4px;background:#F0F2F1;border-radius:8px;padding:2px;width:fit-content;margin-bottom:16px;flex-wrap:wrap;">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.bookings.index', $key === 'all' ? [] : ['status' => $key]) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;{{ $tab === $key ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">{{ $label }} {{ $counts[$key] }}</a>
        @endforeach
    </div>

    <x-card style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Customer</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Property</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Date &amp; slot</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Agent</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Channel</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr style="border-bottom:1px solid #E3E7E4;" x-data="{ rescheduling: false }">
                        <td style="padding:12px 16px;font-weight:600;">{{ $booking->customer->name }}</td>
                        <td style="padding:12px 16px;color:#4A5450;">{{ $booking->property->title }}</td>
                        <td style="padding:12px 16px;color:#4A5450;white-space:nowrap;">{{ $booking->scheduled_at->format('d M, H:i') }}</td>
                        <td style="padding:12px 16px;color:#4A5450;">{{ $booking->agent?->name ?? '—' }}</td>
                        <td style="padding:12px 16px;color:#4A5450;">{{ ucfirst($booking->channel) }}</td>
                        <td style="padding:12px 16px;"><x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge></td>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                                @if($booking->status === 'pending')
                                    <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="color:#157347;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Confirm</button></form>
                                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Cancel</button></form>
                                @elseif($booking->status === 'confirmed')
                                    <button type="button" @click="rescheduling = !rescheduling" style="color:#1D6FA5;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Reschedule</button>
                                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Cancel</button></form>
                                    <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="color:#808B86;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Complete</button></form>
                                @endif
                                <a href="{{ route('admin.bookings.edit', $booking) }}" style="color:#808B86;font-size:12px;font-weight:600;text-decoration:none;">Edit</a>
                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Delete this booking?');"><input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE"><button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Delete</button></form>
                            </div>
                            <form x-show="rescheduling" x-cloak method="POST" action="{{ route('admin.bookings.reschedule', $booking) }}" style="margin-top:8px;display:flex;gap:6px;">
                                @csrf
                                <input type="datetime-local" name="scheduled_at" value="{{ $booking->scheduled_at->format('Y-m-d\TH:i') }}" style="height:30px;border-radius:6px;border:1px solid #E3E7E4;font-size:12px;padding:0 8px;">
                                <button type="submit" style="height:30px;border-radius:6px;background:#0B6B4F;color:#fff;border:none;font-size:12px;padding:0 10px;cursor:pointer;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:24px 16px;text-align:center;color:#808B86;">No bookings in this view.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">
        {{ $bookings->links() }}
    </div>
@endsection
