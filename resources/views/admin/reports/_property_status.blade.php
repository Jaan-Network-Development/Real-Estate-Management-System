<div class="grid grid-cols-2 xl:grid-cols-4 gap-4" style="margin-bottom:16px;">
    <x-kpi-card label="Total Listed"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($data['totalListed']) }}</div></x-kpi-card>
    <x-kpi-card label="Available"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#157347;">{{ number_format($data['available']) }}</div></x-kpi-card>
    <x-kpi-card label="Reserved"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#92580A;">{{ number_format($data['reserved']) }}</div></x-kpi-card>
    <x-kpi-card label="Sold"><div class="num" style="font-size:28px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;color:#526071;">{{ number_format($data['sold']) }}</div></x-kpi-card>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <x-card>
        <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Status by property type</div>
        @php $maxType = max(1, $data['byType']->max('count')); @endphp
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($data['byType'] as $row)
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span style="color:#334155;">{{ ucfirst($row['type']) }}</span><span class="num" style="font-weight:600;">{{ $row['count'] }}</span></div>
                    <div style="height:8px;background:#E2E8F0;border-radius:4px;overflow:hidden;"><div style="width:{{ round($row['count'] / $maxType * 100) }}%;height:100%;background:#0369A1;"></div></div>
                </div>
            @endforeach
        </div>
    </x-card>

    <x-card class="table-scroll">
        <div style="font-size:15px;font-weight:600;margin-bottom:16px;">By location</div>
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Location</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Available</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Reserved</th>
                    <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Sold</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['byLocation'] as $loc)
                    <tr style="border-bottom:1px solid #D3DCE6;">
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
