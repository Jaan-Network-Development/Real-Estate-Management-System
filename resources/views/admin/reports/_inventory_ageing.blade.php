<div class="grid grid-cols-1 sm:grid-cols-3 gap-4" style="margin-bottom:16px;">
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
                <div style="width:100%;height:{{ max(4, round($count / $maxBucket * 100)) }}px;background:#0369A1;border-radius:4px 4px 0 0;"></div>
                <div style="font-size:11px;color:#526071;">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</x-card>

<x-card class="table-scroll">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Longest-listed properties</div>
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#526071;">
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Property</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Location</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Days listed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['longestListed'] as $row)
                <tr style="border-bottom:1px solid #D3DCE6;">
                    <td style="padding:10px 4px;"><a href="{{ route('admin.properties.show', $row['property']) }}" style="color:#111827;text-decoration:none;">{{ $row['property']->title }}</a></td>
                    <td style="padding:10px 4px;color:#334155;">{{ $row['property']->location?->name ?? '—' }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $row['days'] }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="padding:16px 4px;color:#526071;">No active listings.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
