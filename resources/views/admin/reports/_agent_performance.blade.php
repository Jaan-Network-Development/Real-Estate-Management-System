<x-card style="margin-bottom:16px;">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Ranked by value closed</div>
    <div style="display:flex;flex-direction:column;gap:12px;">
        @foreach($data['agents'] as $agent)
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:120px;font-size:13px;font-weight:600;flex-shrink:0;">{{ $agent->name }}</div>
                <div style="flex:1;height:8px;background:#E2E8F0;border-radius:4px;overflow:hidden;"><div style="width:{{ round($agent->value_closed / $data['maxValue'] * 100) }}%;height:100%;background:#0369A1;"></div></div>
                <div class="num" style="width:90px;text-align:right;font-size:13px;font-weight:600;flex-shrink:0;">LKR {{ number_format($agent->value_closed / 1_000_000, 0) }}M</div>
            </div>
        @endforeach
    </div>
</x-card>

<x-card class="table-scroll">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#526071;">
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Agent</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Bookings</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Viewings</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Closings</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Conversion</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['agents'] as $agent)
                <tr style="border-bottom:1px solid #D3DCE6;">
                    <td style="padding:10px 4px;">{{ $agent->name }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $agent->bookings_count }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $agent->viewings }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $agent->closings }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $agent->conversion }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-card>
