<x-card class="table-scroll" style="margin-bottom:16px;overflow-x:auto;">
    <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Bookings by weekday × hour</div>
    <table style="border-collapse:collapse;font-size:12px;">
        <thead>
            <tr>
                <th></th>
                @foreach($data['days'] as $day)
                    <th style="padding:4px 8px;color:#526071;font-weight:500;">{{ $day }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data['slots'] as $hour)
                <tr>
                    <td style="padding:4px 8px;color:#526071;white-space:nowrap;">{{ $hour }}{{ $hour < 12 ? 'am' : 'pm' }}</td>
                    @foreach($data['days'] as $day)
                        @php $count = $data['heatmap'][$hour][$day]; $intensity = $count / $data['maxCell']; @endphp
                        <td style="padding:2px;">
                            <div style="width:32px;height:24px;border-radius:4px;background:color-mix(in srgb, #0369A1 {{ round($intensity * 90) }}%, #E2E8F0);"></div>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</x-card>

<x-card class="table-scroll">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#526071;">
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;">Channel</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Bookings</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Completed</th>
                <th style="padding:8px 4px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">No-show</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['byChannel'] as $row)
                <tr style="border-bottom:1px solid #D3DCE6;">
                    <td style="padding:10px 4px;">{{ $row['channel'] === 'app' ? 'Mobile App' : ucfirst($row['channel']) }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $row['bookings'] }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $row['completed'] }}</td>
                    <td class="num" style="padding:10px 4px;text-align:right;">{{ $row['noshow'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-card>
