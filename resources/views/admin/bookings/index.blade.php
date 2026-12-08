@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')
    <x-page-header title="Bookings" :crumbs="['Admin', 'Sales', 'Bookings']">
        <x-button variant="primary" tag="a" href="{{ route('admin.bookings.create') }}">+ New Booking</x-button>
    </x-page-header>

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
    <div style="display:flex;gap:4px;background:rgba(255,255,255,0.7);border-radius:22px;padding:3px;width:fit-content;margin-bottom:16px;flex-wrap:wrap;">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.bookings.index', $key === 'all' ? [] : ['status' => $key]) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;{{ $tab === $key ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">{{ $label }} {{ $counts[$key] }}</a>
        @endforeach
    </div>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Customer</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Property</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Date &amp; slot</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Agent</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Channel</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr style="border-bottom:1px solid #D3DCE6;" x-data="{ rescheduling: false }">
                        <td style="padding:12px 16px;font-weight:600;">{{ $booking->customer->name }}</td>
                        <td style="padding:12px 16px;color:#334155;">{{ $booking->property->title }}</td>
                        <td style="padding:12px 16px;color:#334155;white-space:nowrap;">{{ $booking->scheduled_at->format('d M, H:i') }}</td>
                        <td style="padding:12px 16px;color:#334155;">{{ $booking->agent?->name ?? '—' }}</td>
                        <td style="padding:12px 16px;color:#334155;">{{ ucfirst($booking->channel) }}</td>
                        <td style="padding:12px 16px;"><x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge></td>
                        <td style="padding:12px 16px;">
                            <div class="flex items-center gap-2 md:flex-wrap md:min-w-[200px]">
                                @if($booking->status === 'pending')
                                    <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="pill-action" style="color:#157347;">Confirm</button></form>
                                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="pill-action" style="color:#B42318;">Cancel</button></form>
                                @elseif($booking->status === 'confirmed')
                                    <button type="button" @click="rescheduling = !rescheduling" class="pill-action" style="color:#155E8F;">Reschedule</button>
                                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="pill-action" style="color:#B42318;">Cancel</button></form>
                                    <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="pill-action" style="color:#526071;">Complete</button></form>
                                @endif
                                <a href="{{ route('admin.bookings.edit', $booking) }}" class="pill-action" style="color:#526071;">Edit</a>
                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?"><input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="pill-action" style="color:#B42318;">Delete</button></form>
                            </div>
                            <form x-show="rescheduling" x-cloak method="POST" action="{{ route('admin.bookings.reschedule', $booking) }}" style="margin-top:8px;display:flex;gap:6px;">
                                @csrf
                                <input type="datetime-local" name="scheduled_at" value="{{ $booking->scheduled_at->format('Y-m-d\TH:i') }}" style="height:30px;border-radius:6px;border:1px solid #D3DCE6;font-size:12px;padding:0 8px;">
                                <button type="submit" style="height:30px;border-radius:6px;background:#0369A1;color:#fff;border:none;font-size:12px;padding:0 10px;cursor:pointer;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:24px 16px;text-align:center;color:#526071;">No bookings in this view.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">
        {{ $bookings->links() }}
    </div>
@endsection
