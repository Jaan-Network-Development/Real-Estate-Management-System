<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" style="margin-bottom:16px;">
    <x-kpi-card label="Total Revenue"><div class="num" style="font-size:24px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">LKR {{ number_format($data['totalRevenue'] / 1_000_000, 1) }}M</div></x-kpi-card>
    <x-kpi-card label="Avg Deal Size"><div class="num" style="font-size:24px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">LKR {{ number_format($data['avgDealSize'] / 1_000_000, 1) }}M</div></x-kpi-card>
    <x-kpi-card label="Deals Closed"><div class="num" style="font-size:24px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($data['dealsClosed']) }}</div></x-kpi-card>
    <x-kpi-card label="YoY Growth">
        @if($data['yoyGrowth'] !== null)
            <div class="num" style="font-size:24px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:{{ $data['yoyGrowth'] >= 0 ? '#157347' : '#B42318' }};">{{ $data['yoyGrowth'] >= 0 ? '▲' : '▼' }} {{ abs($data['yoyGrowth']) }}%</div>
        @else
            <div class="num" style="font-size:24px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#526071;">—</div>
        @endif
    </x-kpi-card>
</div>

<x-card style="margin-bottom:16px;">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Monthly revenue</div>
    @php
        $count = $data['months']->count();
        $step = $count > 1 ? 440 / ($count - 1) : 440;
        $points = $data['months']->map(fn ($m, $i) => round(20 + $i * $step, 1).','.round(70 - ($m['revenue'] / $data['maxRevenue'] * 60), 1))->implode(' ');
    @endphp
    <svg width="100%" height="80" viewBox="0 0 480 80" preserveAspectRatio="none">
        <polyline points="{{ $points }}" fill="none" stroke="#C2703F" stroke-width="2.5"/>
    </svg>
</x-card>

<x-card class="table-scroll">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Monthly breakdown</div>
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#526071;">
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Month</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Deals</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Revenue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['recentMonths'] as $m)
                <tr style="border-bottom:1px solid #D3DCE6;">
                    <td style="padding:10px 4px;">{{ $m['label'] }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $m['deals'] }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">LKR {{ number_format($m['revenue'] / 1_000_000, 1) }}M</td>
                </tr>
            @endforeach
            <tr>
                <td style="padding:10px 4px;font-weight:700;">Total</td>
                <td class="num" style="padding:10px 4px;text-align:right;font-weight:700;">{{ $data['recentMonths']->sum('deals') }}</td>
                <td class="num" style="padding:10px 4px;text-align:right;font-weight:700;">LKR {{ number_format($data['recentMonths']->sum('revenue') / 1_000_000, 1) }}M</td>
            </tr>
        </tbody>
    </table>
</x-card>
