<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:16px;">
    <x-kpi-card label="Total Listed"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($data['totalListed']) }}</div></x-kpi-card>
    <x-kpi-card label="Available"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#157347;">{{ number_format($data['available']) }}</div></x-kpi-card>
    <x-kpi-card label="Reserved"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#B4780D;">{{ number_format($data['reserved']) }}</div></x-kpi-card>
    <x-kpi-card label="Sold"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#808B86;">{{ number_format($data['sold']) }}</div></x-kpi-card>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <x-card>
        <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Status by property type</div>
        @php $maxType = max(1, $data['byType']->max('count')); @endphp
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($data['byType'] as $row)
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span style="color:#4A5450;">{{ ucfirst($row['type']) }}</span><span class="num" style="font-weight:600;">{{ $row['count'] }}</span></div>
                    <div style="height:8px;background:#F0F2F1;border-radius:4px;overflow:hidden;"><div style="width:{{ round($row['count'] / $maxType * 100) }}%;height:100%;background:#0B6B4F;"></div></div>
                </div>
            @endforeach
        </div>
    </x-card>

    <x-card>
        <div style="font-size:15px;font-weight:600;margin-bottom:16px;">By location</div>
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;">Location</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Available</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Reserved</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Sold</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['byLocation'] as $loc)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:10px 4px;">{{ $loc->name }}</td>
                        <td class="num" style="padding:10px 4px;text-align:right;">{{ $loc->available_count }}</td>
                        <td class="num" style="padding:10px 4px;text-align:right;">{{ $loc->reserved_count }}</td>
                        <td class="num" style="padding:10px 4px;text-align:right;">{{ $loc->sold_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-card>
</div>
