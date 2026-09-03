<x-card style="padding:0;overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#808B86;">
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Property</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Type</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Location</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Size</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Price</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Agent</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Listed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($properties as $property)
                <tr style="border-bottom:1px solid #E3E7E4;">
                    <td style="padding:12px 16px;">
                        <a href="{{ route('admin.properties.show', $property) }}" style="text-decoration:none;color:inherit;">
                            <div style="font-weight:600;color:#0E1512;">{{ $property->title }}</div>
                            <div style="font-size:12px;color:#808B86;">{{ $property->reference_code }}</div>
                        </a>
                    </td>
                    <td style="padding:12px 16px;color:#4A5450;">{{ ucfirst($property->type) }}</td>
                    <td style="padding:12px 16px;color:#4A5450;">{{ $property->location?->name ?? '—' }}</td>
                    <td style="padding:12px 16px;color:#4A5450;">{{ $property->sizeLabel() }}</td>
                    <td class="num" style="padding:12px 16px;text-align:right;font-weight:600;">{{ $property->fullPrice() }}</td>
                    <td style="padding:12px 16px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ ucfirst($property->status) }}</x-badge></td>
                    <td style="padding:12px 16px;">
                        @if($property->agent)
                            <x-avatar-initials :name="$property->agent->name" :size="24" />
                        @else
                            <span style="color:#808B86;">—</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;color:#4A5450;white-space:nowrap;">{{ $property->listed_date->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="padding:24px 16px;text-align:center;color:#808B86;">No properties match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
