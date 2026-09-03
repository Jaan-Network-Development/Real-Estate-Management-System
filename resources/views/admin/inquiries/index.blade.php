@extends('layouts.admin')

@section('title', 'Inquiries Pipeline')

@section('content')
    <x-breadcrumb :items="['Admin', 'Sales', 'Inquiries Pipeline']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 20px;">Inquiries Pipeline</h1>

    @php
        $tabs = ['all' => 'All', 'new' => 'New', 'unattended' => 'Unattended', 'attended' => 'Attended'];
    @endphp
    <div style="display:flex;gap:4px;background:#F0F2F1;border-radius:8px;padding:2px;width:fit-content;margin-bottom:16px;">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.inquiries.index', $key === 'all' ? [] : ['status' => $key]) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;{{ $status === $key ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">{{ $label }} {{ $counts[$key] }}</a>
        @endforeach
    </div>

    <x-card style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Contact</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Property</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Message</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Received</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inquiry)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:10px 16px;font-weight:600;">{{ $inquiry->name }}</td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ $inquiry->contact }}</td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ $inquiry->property?->title ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#4A5450;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $inquiry->message ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#808B86;white-space:nowrap;">{{ $inquiry->created_at->diffForHumans() }}</td>
                        <td style="padding:10px 16px;">
                            <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="height:30px;border-radius:6px;border:1px solid #E3E7E4;font-size:12px;padding:0 6px;">
                                    <option value="new" @selected($inquiry->status === 'new')>New</option>
                                    <option value="unattended" @selected($inquiry->status === 'unattended')>Unattended</option>
                                    <option value="attended" @selected($inquiry->status === 'attended')>Attended</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="padding:16px;color:#808B86;">No inquiries in this view.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">{{ $inquiries->links() }}</div>
@endsection
