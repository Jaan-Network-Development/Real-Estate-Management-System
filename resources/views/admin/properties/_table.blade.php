<x-card class="table-scroll" style="padding:0;overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="text-align:left;color:#526071;">
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Property &amp; reference</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Type</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Location</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Size</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Price</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Status</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Agent</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Listed</th>
                <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($properties as $property)
                <tr style="border-bottom:1px solid #D3DCE6;">
                    <td style="padding:12px 16px;">
                        <a href="{{ route('admin.properties.show', $property) }}" class="flex items-center gap-3">
                            @include('admin.properties._type-icon')
                            <span>
                                <span style="display:block;font-weight:700;white-space:nowrap;">{{ $property->title }}</span>
                                <span style="font-family:monospace;font-size:11px;background:#F1F5F9;border-radius:6px;padding:1px 6px;">{{ $property->reference_code }}</span>
                            </span>
                        </a>
                    </td>
                    <td style="padding:12px 16px;color:#334155;">{{ ucfirst($property->type) }}</td>
                    <td style="padding:12px 16px;color:#334155;">{{ $property->location?->name ?? '—' }}</td>
                    <td style="padding:12px 16px;color:#334155;white-space:nowrap;">{{ $property->sizeLabel() }}</td>
                    <td class="num" style="padding:12px 16px;text-align:right;font-weight:600;white-space:nowrap;">{{ $property->fullPrice() }}</td>
                    <td style="padding:12px 16px;"><x-badge :bg="$property->statusColor()['bg']" :color="$property->statusColor()['text']">{{ $property->status === 'sold' ? '' : '✓ ' }}{{ ucfirst($property->status) }}</x-badge></td>
                    <td style="padding:12px 16px;color:#334155;white-space:nowrap;">{{ $property->agent?->name ?? '—' }}</td>
                    <td style="padding:12px 16px;color:#334155;white-space:nowrap;">{{ $property->listed_date->format('d M Y') }}</td>
                    <td style="padding:12px 16px;">@include('admin.properties._actions')</td>
                </tr>
            @empty
                <tr><td colspan="9" style="padding:24px 16px;text-align:center;color:#526071;">No properties match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
