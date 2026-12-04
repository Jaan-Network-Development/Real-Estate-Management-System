@extends('layouts.admin')

@section('title', 'Calendar')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Calendar']" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Calendar</h1>
        <div style="display:flex;align-items:center;gap:10px;">
            <a href="{{ route('admin.calendar.index', ['month' => $prevMonth]) }}" style="width:32px;height:32px;border-radius:8px;border:1px solid #E3E7E4;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#0E1512;">‹</a>
            <div style="font-size:14px;font-weight:600;min-width:140px;text-align:center;">{{ $month->format('F Y') }}</div>
            <a href="{{ route('admin.calendar.index', ['month' => $nextMonth]) }}" style="width:32px;height:32px;border-radius:8px;border:1px solid #E3E7E4;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#0E1512;">›</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:220px 1fr;gap:16px;">
        <div style="display:flex;flex-direction:column;gap:16px;">
            <x-card>
                <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Agents</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach($agents as $agent)
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#4A5450;">
                            <div style="width:8px;height:8px;border-radius:999px;background:{{ $agent->color ?? '#808B86' }};flex-shrink:0;"></div>
                            {{ $agent->name }}
                        </div>
                    @endforeach
                </div>
            </x-card>
            <x-card>
                <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Booking status</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#4A5450;"><div style="width:8px;height:8px;border-radius:999px;background:#157347;"></div>Confirmed</div>
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#4A5450;"><div style="width:8px;height:8px;border-radius:999px;background:#B4780D;"></div>Pending</div>
                </div>
            </x-card>
        </div>

        <x-card style="padding:0;">
            <div style="display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid #E3E7E4;">
                @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow)
                    <div style="padding:10px;text-align:center;font-size:12px;font-weight:600;color:#808B86;">{{ $dow }}</div>
                @endforeach
            </div>
            <div style="display:grid;grid-template-columns:repeat(7,1fr);">
                @foreach($days as $day)
                    <div style="min-height:110px;border-right:1px solid #E3E7E4;border-bottom:1px solid #E3E7E4;padding:6px;{{ $day['inMonth'] ? '' : 'background:#FAFAF9;' }}">
                        <div style="font-size:12px;{{ $day['isToday'] ? 'display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:999px;background:#0B6B4F;color:#fff;font-weight:600;' : ($day['inMonth'] ? 'color:#0E1512;' : 'color:#CBD2CD;') }}">{{ $day['date']->day }}</div>
                        <div style="display:flex;flex-direction:column;gap:3px;margin-top:6px;">
                            @foreach($day['leaves'] as $leave)
                                <div style="font-size:10px;padding:2px 5px;border-radius:4px;background:#F0F2F1;color:#4A5450;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $leave->user->name }} — {{ auth()->user()->isAdmin() || auth()->id() === $leave->user_id ? $leave->type.' leave' : 'on leave' }}</div>
                            @endforeach
                            @foreach($day['bookings']->take(3) as $booking)
                                @php $color = $booking->agent->color ?? '#808B86'; @endphp
                                <a href="{{ route('admin.bookings.edit', $booking) }}" title="{{ $booking->customer->name }} — {{ $booking->property->title }}" style="display:block;font-size:10px;padding:2px 5px;border-radius:4px;background:color-mix(in srgb, {{ $color }} 15%, white);color:{{ $color }};text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $booking->scheduled_at->format('H:i') }} Viewing</a>
                            @endforeach
                            @if($day['bookings']->count() > 3)
                                <div style="font-size:10px;color:#808B86;">+{{ $day['bookings']->count() - 3 }} more</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
@endsection
