@extends('layouts.admin')

@section('title', 'Calendar')

@section('content')
    <x-page-header title="Calendar" :crumbs="['Admin', 'Sales', 'Calendar']">
        <div style="display:flex;align-items:center;gap:10px;">
            <a href="{{ route('admin.calendar.index', ['month' => $prevMonth]) }}" class="circle-btn">‹</a>
            <div style="font-size:14px;font-weight:600;min-width:140px;text-align:center;">{{ $month->format('F Y') }}</div>
            <a href="{{ route('admin.calendar.index', ['month' => $nextMonth]) }}" class="circle-btn">›</a>
        </div>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-[220px_minmax(0,1fr)] gap-4">
        <div class="order-2 lg:order-1" style="display:flex;flex-direction:column;gap:16px;">
            <x-card>
                <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Agents</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach($agents as $agent)
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;">
                            <div style="width:8px;height:8px;border-radius:999px;background:{{ $agent->color ?? '#526071' }};flex-shrink:0;"></div>
                            {{ $agent->name }}
                        </div>
                    @endforeach
                </div>
            </x-card>
            <x-card>
                <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Booking status</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;"><div style="width:8px;height:8px;border-radius:999px;background:#157347;"></div>Confirmed</div>
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;"><div style="width:8px;height:8px;border-radius:999px;background:#92580A;"></div>Pending</div>
                </div>
            </x-card>
        </div>

        <x-card class="order-1 lg:order-2 min-w-0 overflow-x-auto" style="padding:0;">
            <div class="min-w-[640px]">
            <div style="display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid #D3DCE6;">
                @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow)
                    <div style="padding:10px;text-align:center;font-size:12px;font-weight:600;color:#526071;">{{ $dow }}</div>
                @endforeach
            </div>
            <div style="display:grid;grid-template-columns:repeat(7,1fr);">
                @foreach($days as $day)
                    <div style="min-height:110px;border-right:1px solid #D3DCE6;border-bottom:1px solid #D3DCE6;padding:6px;{{ $day['inMonth'] ? '' : 'background:#FAFAF9;' }}">
                        <div style="font-size:12px;{{ $day['isToday'] ? 'display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:999px;background:#0369A1;color:#fff;font-weight:600;' : ($day['inMonth'] ? 'color:#111827;' : 'color:#64748B;') }}">{{ $day['date']->day }}</div>
                        <div style="display:flex;flex-direction:column;gap:3px;margin-top:6px;">
                            @foreach($day['leaves'] as $leave)
                                <div style="font-size:11px;padding:2px 5px;border-radius:4px;background:#E2E8F0;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $leave->user->name }} — {{ auth()->user()->isAdmin() || auth()->id() === $leave->user_id ? $leave->type.' leave' : 'on leave' }}</div>
                            @endforeach
                            @foreach($day['bookings']->take(3) as $booking)
                                @php $color = $booking->agent->color ?? '#526071'; @endphp
                                <a href="{{ route('admin.bookings.edit', $booking) }}" title="{{ $booking->customer->name }} — {{ $booking->property->title }}" style="display:block;font-size:11px;padding:2px 5px;border-radius:4px;background:color-mix(in srgb, {{ $color }} 15%, white);color:color-mix(in srgb, {{ $color }} 60%, black);border-left:3px solid {{ $color }};font-weight:600;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $booking->scheduled_at->format('H:i') }} Viewing</a>
                            @endforeach
                            @if($day['bookings']->count() > 3)
                                <div style="font-size:11px;color:#526071;">+{{ $day['bookings']->count() - 3 }} more</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        </x-card>
    </div>
@endsection
