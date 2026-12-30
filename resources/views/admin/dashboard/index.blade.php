@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $millions = fn (float $value) => number_format($value / 1_000_000, 1).'M';
        $availablePct = $totalProperties ? round($available / $totalProperties * 100) : 0;
        $reservedPct = $totalProperties ? round($reserved / $totalProperties * 100) : 0;
        $peakKeys = $months->filter(fn ($m) => $m['value_sold'] > 0)->sortByDesc('value_sold')->take(2)->keys();
        $topKey = $peakKeys->first();
    @endphp
    <h1 class="sr-only">Dashboard</h1>

    <section class="breeze-hero flex flex-col gap-4 p-5 pb-12 lg:flex-row lg:items-center lg:justify-between lg:pb-8" style="margin-bottom:16px;">
        <div>
            <div style="font-size:12px;opacity:0.9;">Value sold this year</div>
            <div class="num" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:34px;font-weight:700;line-height:1.2;">LKR {{ $millions($valueSoldThisYear) }}</div>
            @if($valueSoldDelta !== null)
                <span style="font-size:12px;font-weight:600;background:rgba(255,255,255,0.22);border-radius:999px;padding:3px 10px;">{{ $valueSoldDelta >= 0 ? '▲' : '▼' }} {{ abs($valueSoldDelta) }}% this month vs last</span>
            @endif
        </div>

        @if($targetPct !== null)
            <div style="min-width:220px;">
                <div class="flex justify-between gap-4" style="font-size:12px;"><span>Annual target</span><strong class="num">LKR {{ $millions($annualTarget) }}</strong></div>
                <div style="height:8px;border-radius:999px;background:rgba(255,255,255,0.3);margin:6px 0;overflow:hidden;"><div style="height:100%;width:{{ min(100, $targetPct) }}%;background:#A3E635;"></div></div>
                <div style="font-size:12px;">{{ $targetPct }}% achieved</div>
            </div>
        @elseif(auth()->user()->isAdmin())
            <a href="{{ route('admin.settings.index') }}" style="font-size:12px;text-decoration:underline;">Set an annual sales target →</a>
        @endif

        @if(auth()->user()->hasPermission('inquiries.manage'))
            <a href="{{ route('admin.inquiries.index', ['status' => 'unattended']) }}" class="glass flex items-center gap-3 px-4 py-3" style="color:#111827;">
                <span style="width:34px;height:34px;border-radius:999px;background:#111827;color:#BEF264;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✦</span>
                <span style="flex:1;"><strong style="display:block;font-size:13px;">Smart Insights</strong><span style="font-size:12px;color:#334155;">{{ $unattendedInquiries }} unattended {{ Str::plural('inquiry', $unattendedInquiries) }}</span></span>
                <span aria-hidden="true">→</span>
            </a>
        @endif
    </section>

    <div class="grid grid-cols-3 gap-3 xl:grid-cols-4" style="margin-bottom:16px;">
        @foreach([
            ['🏠', $totalProperties, 'Properties', $available.' avail', '#4D7C0F', '#ECFCCB'],
            ['📅', $bookingsThisMonth, 'Bookings', $bookingsDelta !== null ? ($bookingsDelta >= 0 ? '▲' : '▼').' '.abs($bookingsDelta).'%' : 'this month', '#4D7C0F', '#ECFCCB'],
            ['💬', $activeInquiries, 'Inquiries', $unattendedInquiries.' urgent', '#BE123C', '#FFE4E6'],
        ] as [$emoji, $value, $label, $chip, $chipColor, $chipBg])
            <div class="glass p-3 lg:p-5">
                <div class="flex flex-wrap items-center justify-between gap-1">
                    <span aria-hidden="true">{{ $emoji }}</span>
                    <x-badge :bg="$chipBg" :color="$chipColor" style="font-size:11px;padding:2px 6px;">{{ $chip }}</x-badge>
                </div>
                <div class="num" style="font-size:26px;font-weight:700;margin-top:6px;">{{ number_format($value) }}</div>
                <div style="font-size:12px;color:#526071;">{{ $label }}</div>
            </div>
        @endforeach
        <div class="glass col-span-3 p-4 xl:col-span-1 xl:p-5">
            <div class="flex justify-between" style="font-size:13px;font-weight:600;"><span>Inventory split</span><span style="color:#526071;font-weight:500;">{{ number_format($totalProperties) }} units</span></div>
            <div style="display:flex;height:8px;border-radius:999px;overflow:hidden;margin:16px 0 10px;background:#CBD5E1;">
                <div style="width:{{ $availablePct }}%;background:#65A30D;"></div>
                <div style="width:{{ $reservedPct }}%;background:#8B5CF6;"></div>
            </div>
            <div class="flex justify-between" style="font-size:12px;color:#334155;"><span><b style="color:#3F6212;">{{ $available }}</b> Avail</span><span><b style="color:#6D28D9;">{{ $reserved }}</b> Res</span><span><b>{{ $sold }}</b> Sold</span></div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]" style="margin-bottom:16px;">
        <x-card>
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <div style="font-size:15px;font-weight:700;">Revenue Flow &amp; Bookings</div>
                    <div style="font-size:12px;color:#526071;">Value sold per month · green bars mark the two best months</div>
                </div>
                <span style="font-size:11px;font-weight:600;background:#111827;color:#fff;border-radius:999px;padding:6px 12px;">Last 12 months</span>
            </div>
            @if($topKey !== null)
                <div style="margin-top:12px;font-size:12px;"><span style="color:#526071;">Peak: {{ $months[$topKey]['label'] }}</span> <strong>LKR {{ $millions($months[$topKey]['value_sold']) }} · {{ $months[$topKey]['bookings'] }} bookings</strong></div>
            @endif
            <div class="flex items-end justify-between gap-1" style="height:180px;margin-top:12px;">
                @foreach($months as $key => $month)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2" title="{{ $month['label'] }}: LKR {{ $millions($month['value_sold']) }}, {{ $month['bookings'] }} bookings">
                        <span class="num hidden xl:block" style="font-size:10px;font-weight:600;color:#334155;white-space:nowrap;">{{ $month['value_sold'] >= 1_000_000_000 ? number_format($month['value_sold'] / 1_000_000_000, 1).'B' : ($month['value_sold'] > 0 ? number_format($month['value_sold'] / 1_000_000).'M' : '') }}</span>
                        <div style="width:100%;max-width:28px;height:{{ $month['value_sold'] > 0 ? max(8, round($month['value_sold'] / $maxValueSold * 75)).'%' : '3px' }};border-radius:999px;background:{{ $peakKeys->contains($key) ? 'linear-gradient(#4D7C0F,#84CC16)' : 'linear-gradient(#7C8CA3,#B6C2D3)' }};"></div>
                        <span style="font-size:11px;font-weight:600;color:#334155;">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>

        <x-card class="table-scroll">
            <div class="flex justify-between" style="margin-bottom:12px;">
                <span style="font-size:15px;font-weight:700;">Recent Bookings</span>
                @if(auth()->user()->hasPermission('bookings.view'))
                    <a href="{{ route('admin.bookings.index') }}" class="pill-action" style="color:#0369A1;">View all →</a>
                @endif
            </div>
            <div class="flex flex-col gap-2">
                @forelse($recentBookings as $booking)
                    <div class="flex items-center justify-between gap-2" style="background:#F8FAFC;border-radius:14px;padding:10px 12px;">
                        <div style="min-width:0;">
                            <div style="font-size:13px;font-weight:600;">{{ $booking->customer->name }}</div>
                            <div style="font-size:12px;color:#526071;">{{ $booking->property->title }}</div>
                        </div>
                        <x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge>
                    </div>
                @empty
                    <div style="color:#526071;font-size:13px;">No bookings yet.</div>
                @endforelse
            </div>
        </x-card>
    </div>

    <x-card style="margin-bottom:16px;">
        <div style="font-size:15px;font-weight:700;">Top Performing Agents</div>
        <div style="font-size:12px;color:#526071;margin-bottom:12px;">Ranked by closed value · meter compares with the leader</div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @forelse($topAgents as $i => $agent)
                @php $share = (int) round($agent->value_closed / $maxAgentValue * 100); @endphp
                <div style="background:#F8FAFC;border-radius:16px;padding:12px;">
                    <div class="flex items-center gap-2">
                        <x-avatar-initials :name="$agent->name" :size="32" />
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;" class="truncate">{{ $agent->name }}</div>
                            <div style="font-size:11px;color:#526071;">{{ $agent->bookings_count }} bookings</div>
                        </div>
                        <strong class="num" style="font-size:12px;">LKR {{ $millions($agent->value_closed) }}</strong>
                    </div>
                    <div class="tick-bar" role="img" aria-label="{{ $share }}% of the leader" style="margin-top:10px;--ticks:{{ $i % 2 ? '#84CC16' : '#8B5CF6' }};">
                        @for($tick = 1; $tick <= 20; $tick++)
                            <span @class(['on' => $tick * 5 <= $share])></span>
                        @endfor
                    </div>
                </div>
            @empty
                <div style="color:#526071;font-size:13px;">No agents yet.</div>
            @endforelse
        </div>
    </x-card>

    @if($myTasks->isNotEmpty() || $followUps->isNotEmpty())
        <x-card style="margin-bottom:16px;">
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Needs attention today</div>
            @foreach($myTasks as $task)
                <div style="font-size:13px;padding:6px 0;border-bottom:1px solid #D3DCE6;"><a href="{{ route('admin.tasks.index') }}" style="color:inherit;">Task: {{ $task->title }}</a> <span style="color:{{ $task->isOverdue() ? '#B42318' : '#526071' }};">· {{ $task->due_on->format('j M') }}</span></div>
            @endforeach
            @foreach($followUps as $inquiry)
                <div style="font-size:13px;padding:6px 0;border-bottom:1px solid #D3DCE6;"><a href="{{ route('admin.inquiries.index') }}" style="color:inherit;">Follow up with {{ $inquiry->name }}</a> <span style="color:#B42318;">· {{ $inquiry->follow_up_on->format('j M') }}</span></div>
            @endforeach
        </x-card>
    @endif

    {{-- listings + activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-4">
        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Newly listed properties</div>
            <div style="display:flex;gap:16px;overflow-x:auto;">
                @forelse($newProperties as $property)
                    <a href="{{ route('admin.properties.show', $property) }}" style="min-width:220px;text-decoration:none;color:inherit;">
                        <div style="height:130px;border-radius:10px;background:repeating-linear-gradient(45deg,#E2E8F0,#E2E8F0 10px,#D3DCE6 10px,#D3DCE6 20px);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                            @if($property->coverUrl())<img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">@endif
                            <span style="position:relative;font-family:monospace;font-size:11px;color:#526071;background:#FFFFFF;padding:2px 6px;border-radius:4px;">{{ $property->reference_code }}</span>
                            <span style="position:absolute;top:8px;left:8px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge></span>
                        </div>
                        <div style="font-size:14px;font-weight:600;margin-top:8px;">{{ $property->title }}</div>
                        <div style="font-size:12px;color:#526071;">{{ $property->location?->name }}</div>
                        <div class="num" style="font-size:15px;font-weight:600;margin-top:4px;">{{ $property->formattedPrice() }}</div>
                    </a>
                @empty
                    <div style="color:#526071;font-size:13px;">No properties yet.</div>
                @endforelse
            </div>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:14px;">Activity</div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                @forelse($activity as $item)
                    <div style="display:flex;gap:10px;">
                        <div style="width:8px;height:8px;border-radius:999px;background:{{ $item['color'] }};margin-top:5px;flex-shrink:0;"></div>
                        <div style="font-size:13px;color:#334155;">{!! $item['text'] !!}<div style="font-size:11px;color:#526071;margin-top:2px;">{{ $item['at']?->diffForHumans() }}</div></div>
                    </div>
                @empty
                    <div style="color:#526071;font-size:13px;">No recent activity.</div>
                @endforelse
            </div>
        </x-card>
    </div>
@endsection
