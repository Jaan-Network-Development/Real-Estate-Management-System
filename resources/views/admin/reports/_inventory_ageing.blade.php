<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:16px;">
    <x-kpi-card label="Avg Days on Market"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ $data['avgDays'] }}</div></x-kpi-card>
    <x-kpi-card label="Listings > 180 days"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#B42318;">{{ $data['over180'] }}</div></x-kpi-card>
    <x-kpi-card label="Sold within 30 days"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#157347;">{{ $data['soldWithin30Pct'] }}%</div></x-kpi-card>
</div>

<x-card style="margin-bottom:16px;">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Days-on-market distribution</div>
    @php $maxBucket = max(1, max($data['buckets'])); @endphp
    <div style="display:flex;align-items:flex-end;gap:16px;height:140px;">
        @foreach($data['buckets'] as $label => $count)
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;">
                <div class="num" style="font-size:12px;font-weight:600;">{{ $count }}</div>
                <div style="width:100%;height:{{ max(4, round($count / $maxBucket * 100)) }}px;background:#0B6B4F;border-radius:4px 4px 0 0;"></div>
                <div style="font-size:11px;color:#808B86;">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</x-card>

<x-card>
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Longest-listed properties</div>
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#808B86;">
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Property</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Location</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Days listed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['longestListed'] as $row)
                <tr style="border-bottom:1px solid #E3E7E4;">
                    <td style="padding:10px 4px;"><a href="{{ route('admin.properties.show', $row['property']) }}" style="color:#0E1512;text-decoration:none;">{{ $row['property']->title }}</a></td>
                    <td style="padding:10px 4px;color:#4A5450;">{{ $row['property']->location?->name ?? '—' }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $row['days'] }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="padding:16px 4px;color:#808B86;">No active listings.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
