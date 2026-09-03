@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-breadcrumb :items="['Admin', 'Dashboard']" />
    <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Dashboard</h1>
        <div style="font-size:13px;color:#808B86;">{{ now()->format('l, j F Y') }}</div>
    </div>

    {{-- KPI row --}}
    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:24px;">
        <x-kpi-card label="Total Properties">
            <div class="num" style="font-size:32px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($totalProperties) }}</div>
            @php
                $availablePct = $totalProperties ? round($available / $totalProperties * 100) : 0;
                $reservedPct = $totalProperties ? round($reserved / $totalProperties * 100) : 0;
                $soldPct = max(0, 100 - $availablePct - $reservedPct);
            @endphp
            <div style="display:flex;height:6px;border-radius:4px;overflow:hidden;margin:12px 0 8px;background:#F0F2F1;">
                <div style="width:{{ $availablePct }}%;background:#157347;"></div>
                <div style="width:{{ $reservedPct }}%;background:#B4780D;"></div>
                <div style="width:{{ $soldPct }}%;background:#808B86;"></div>
            </div>
            <div style="display:flex;gap:12px;font-size:12px;color:#808B86;flex-wrap:wrap;">
                <span>{{ number_format($available) }} Available</span><span>{{ number_format($reserved) }} Reserved</span><span>{{ number_format($sold) }} Sold</span>
            </div>
        </x-kpi-card>

        <x-kpi-card label="Bookings This Month">
            <div style="display:flex;align-items:baseline;gap:8px;">
                <div class="num" style="font-size:32px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($bookingsThisMonth) }}</div>
                @if($bookingsDelta !== null)
                    <div style="font-size:12px;font-weight:600;color:{{ $bookingsDelta >= 0 ? '#157347' : '#B42318' }};background:{{ $bookingsDelta >= 0 ? '#E7F3EC' : '#FDECEA' }};border-radius:999px;padding:2px 8px;">{{ $bookingsDelta >= 0 ? '▲' : '▼' }} {{ abs($bookingsDelta) }}%</div>
                @endif
            </div>
            <div style="font-size:12px;color:#808B86;margin:12px 0 4px;">vs {{ number_format($bookingsLastMonth) }} last month</div>
            @php
                $sparkPoints = $months->map(fn ($m) => $m['bookings'])->values();
                $sparkMax = max(1, $sparkPoints->max());
                $sparkStep = $sparkPoints->count() > 1 ? 200 / ($sparkPoints->count() - 1) : 200;
                $sparkline = $sparkPoints->map(fn ($v, $i) => round($i * $sparkStep, 1).','.round(30 - ($v / $sparkMax * 26), 1))->implode(' ');
            @endphp
            <svg width="100%" height="36" viewBox="0 0 200 36" preserveAspectRatio="none" style="margin-top:6px;">
                <polyline points="{{ $sparkline }}" fill="none" stroke="#0B6B4F" stroke-width="2"/>
            </svg>
        </x-kpi-card>

        <x-kpi-card label="Revenue / Value Sold">
            <div class="num" style="font-size:32px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">LKR {{ number_format($valueSoldTotal / 1_000_000, 1) }}M</div>
            @if($valueSoldDelta !== null)
                <div style="font-size:12px;font-weight:600;color:{{ $valueSoldDelta >= 0 ? '#157347' : '#B42318' }};background:{{ $valueSoldDelta >= 0 ? '#E7F3EC' : '#FDECEA' }};border-radius:999px;padding:2px 8px;display:inline-block;margin:10px 0 4px;">{{ $valueSoldDelta >= 0 ? '▲' : '▼' }} {{ abs($valueSoldDelta) }}%</div>
            @endif
            @php
                $valuePoints = $months->map(fn ($m) => $m['value_sold'])->values();
                $valueMax = max(1, $valuePoints->max());
                $valueStep = $valuePoints->count() > 1 ? 200 / ($valuePoints->count() - 1) : 200;
                $valueSpark = $valuePoints->map(fn ($v, $i) => round($i * $valueStep, 1).','.round(30 - ($v / $valueMax * 26), 1))->implode(' ');
            @endphp
            <svg width="100%" height="36" viewBox="0 0 200 36" preserveAspectRatio="none" style="margin-top:6px;">
                <polyline points="{{ $valueSpark }}" fill="none" stroke="#C2703F" stroke-width="2"/>
            </svg>
        </x-kpi-card>

        <x-kpi-card label="Active Inquiries">
            <div class="num" style="font-size:32px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($activeInquiries) }}</div>
            <a href="{{ route('admin.inquiries.index') }}" style="font-size:12px;color:#B42318;font-weight:600;margin-top:12px;display:inline-block;text-decoration:underline;">{{ $unattendedInquiries }} unattended →</a>
        </x-kpi-card>
    </div>

    {{-- chart row --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:24px;">
        <x-card>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <div style="font-size:15px;font-weight:600;">Sales performance</div>
            </div>
            @php
                $count = $months->count();
                $chartStep = $count > 1 ? 440 / ($count - 1) : 440;
                $linePoints = $months->map(fn ($m, $i) => round(20 + $i * $chartStep, 1).','.round(150 - ($m['value_sold'] / $maxValueSold * 120), 1))->implode(' ');
            @endphp
            <div style="display:flex;align-items:flex-end;gap:10px;height:180px;padding:0 4px;position:relative;">
                <svg width="100%" height="180" viewBox="0 0 480 180" preserveAspectRatio="none" style="position:absolute;left:0;top:0;">
                    <polyline points="{{ $linePoints }}" fill="none" stroke="#C2703F" stroke-width="2.5"/>
                </svg>
                <div style="display:flex;align-items:flex-end;gap:18px;width:100%;height:100%;">
                    @foreach($months as $i => $month)
                        @php $barHeight = max(4, round($month['bookings'] / $maxBookings * 100)); @endphp
                        <div style="width:20px;height:{{ $barHeight }}%;background:{{ $i === $count - 1 ? '#0B6B4F' : '#E8F2EE' }};border-radius:4px 4px 0 0;"></div>
                    @endforeach
                </div>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:11px;color:#808B86;margin-top:8px;padding:0 4px;">
                @foreach($months as $month)
                    <span>{{ $month['label'] }}</span>
                @endforeach
            </div>
            <div style="display:flex;gap:16px;margin-top:12px;font-size:12px;color:#4A5450;">
                <div style="display:flex;align-items:center;gap:6px;"><div style="width:10px;height:10px;border-radius:2px;background:#E8F2EE;border:1px solid #0B6B4F;"></div>Bookings</div>
                <div style="display:flex;align-items:center;gap:6px;"><div style="width:10px;height:2px;background:#C2703F;"></div>Value sold</div>
            </div>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Property status</div>
            @php
                $availCut = $availablePct;
                $reservedCut = $availablePct + $reservedPct;
            @endphp
            <div style="display:flex;justify-content:center;margin-bottom:16px;">
                <div style="width:140px;height:140px;border-radius:999px;background:conic-gradient(#157347 0% {{ $availCut }}%, #B4780D {{ $availCut }}% {{ $reservedCut }}%, #CBD2CD {{ $reservedCut }}% 100%);display:flex;align-items:center;justify-content:center;position:relative;">
                    <div style="width:96px;height:96px;border-radius:999px;background:#FFFFFF;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                        <div class="num" style="font-size:22px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($totalProperties) }}</div>
                        <div style="font-size:11px;color:#808B86;">Total</div>
                    </div>
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                    <div style="width:8px;height:8px;border-radius:999px;background:#157347;"></div>
                    <span style="flex:1;color:#4A5450;">Available</span><span class="num" style="font-weight:600;">{{ number_format($available) }} · {{ $availablePct }}%</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                    <div style="width:8px;height:8px;border-radius:999px;background:#B4780D;"></div>
                    <span style="flex:1;color:#4A5450;">Reserved</span><span class="num" style="font-weight:600;">{{ number_format($reserved) }} · {{ $reservedPct }}%</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                    <div style="width:8px;height:8px;border-radius:999px;background:#CBD2CD;"></div>
                    <span style="flex:1;color:#4A5450;">Sold</span><span class="num" style="font-weight:600;">{{ number_format($sold) }} · {{ $soldPct }}%</span>
                </div>
            </div>
        </x-card>
    </div>

    {{-- bookings + agents --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Recent bookings</div>
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="text-align:left;color:#808B86;">
                        <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Customer</th>
                        <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Property</th>
                        <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr style="border-bottom:1px solid #E3E7E4;">
                            <td style="padding:10px 4px;">{{ $booking->customer->name }}</td>
                            <td style="padding:10px 4px;color:#4A5450;">{{ $booking->property->title }}</td>
                            <td style="padding:10px 4px;">
                                <x-badge :bg="$booking->statusColor()['bg']" :color="$booking->statusColor()['text']">{{ $booking->statusLabel() }}</x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding:16px 4px;color:#808B86;">No bookings yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Top performing agents</div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                @forelse($topAgents as $i => $agent)
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:24px;text-align:center;font-size:12px;color:#808B86;">{{ $i + 1 }}</div>
                        <x-avatar-initials :name="$agent->name" />
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;">{{ $agent->name }}</div>
                            <div style="height:4px;background:#F0F2F1;border-radius:2px;margin-top:4px;"><div style="width:{{ round($agent->value_closed / $maxAgentValue * 100) }}%;height:100%;background:#0B6B4F;border-radius:2px;"></div></div>
                        </div>
                        <div style="text-align:right;font-size:12px;color:#4A5450;">
                            <div class="num" style="font-weight:600;">{{ $agent->bookings_count }}</div>
                            <div class="num" style="color:#808B86;">LKR {{ number_format($agent->value_closed / 1_000_000, 0) }}M</div>
                        </div>
                    </div>
                @empty
                    <div style="color:#808B86;font-size:13px;">No agents yet.</div>
                @endforelse
            </div>
        </x-card>
    </div>

    {{-- listings + activity --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">
        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Newly listed properties</div>
            <div style="display:flex;gap:16px;overflow-x:auto;">
                @forelse($newProperties as $property)
                    <a href="{{ route('admin.properties.show', $property) }}" style="min-width:220px;text-decoration:none;color:inherit;">
                        <div style="height:130px;border-radius:10px;background:repeating-linear-gradient(45deg,#F0F2F1,#F0F2F1 10px,#E3E7E4 10px,#E3E7E4 20px);display:flex;align-items:center;justify-content:center;position:relative;">
                            <span style="font-family:monospace;font-size:11px;color:#808B86;background:#FFFFFF;padding:2px 6px;border-radius:4px;">{{ $property->reference_code }}</span>
                            <span style="position:absolute;top:8px;left:8px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge></span>
                        </div>
                        <div style="font-size:14px;font-weight:600;margin-top:8px;">{{ $property->title }}</div>
                        <div style="font-size:12px;color:#808B86;">{{ $property->location?->name }}</div>
                        <div class="num" style="font-size:15px;font-weight:600;margin-top:4px;">{{ $property->formattedPrice() }}</div>
                    </a>
                @empty
                    <div style="color:#808B86;font-size:13px;">No properties yet.</div>
                @endforelse
            </div>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:14px;">Activity</div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                @forelse($activity as $item)
                    <div style="display:flex;gap:10px;">
                        <div style="width:8px;height:8px;border-radius:999px;background:{{ $item['color'] }};margin-top:5px;flex-shrink:0;"></div>
                        <div style="font-size:13px;color:#4A5450;">{!! $item['text'] !!}<div style="font-size:11px;color:#808B86;margin-top:2px;">{{ $item['at']?->diffForHumans() }}</div></div>
                    </div>
                @empty
                    <div style="color:#808B86;font-size:13px;">No recent activity.</div>
                @endforelse
            </div>
        </x-card>
    </div>
@endsection
