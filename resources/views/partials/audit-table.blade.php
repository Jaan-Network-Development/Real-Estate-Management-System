<x-card class="table-scroll" style="padding:0;overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <tr style="text-align:left;color:#526071;">
            @foreach(['When (UTC)', 'User', 'Event', 'Record', 'Details', 'IP'] as $heading)
                <th style="padding:12px 16px;">{{ $heading }}</th>
            @endforeach
        </tr>
        @forelse($entries as $entry)
            <tr style="border-top:1px solid #D3DCE6;">
                <td style="padding:8px 16px;white-space:nowrap;">{{ $entry->created_at->utc()->format('Y-m-d H:i:s') }}</td>
                <td style="padding:8px 16px;">{{ $entry->user?->email ?? ($entry->user_id ? '#'.$entry->user_id : '—') }}</td>
                <td style="padding:8px 16px;">{{ $entry->event }}</td>
                <td style="padding:8px 16px;">{{ $entry->subject_type ? $entry->subject_type.' #'.$entry->subject_id : '—' }}</td>
                <td style="padding:8px 16px;color:#334155;">{{ $entry->context ? json_encode($entry->context) : '' }}</td>
                <td style="padding:8px 16px;">{{ $entry->ip_address }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="padding:16px;color:#526071;">No entries yet.</td></tr>
        @endforelse
    </table>
</x-card>
<div style="margin-top:16px;">{{ $entries->links() }}</div>
