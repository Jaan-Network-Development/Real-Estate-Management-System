@extends('layouts.admin')

@section('title', 'Inquiries Pipeline')

@section('content')
    <x-page-header title="Inquiries Pipeline" :crumbs="['Admin', 'Sales', 'Inquiries Pipeline']" />

    <details class="glass p-4" style="margin-bottom:16px;" @if($errors->any()) open @endif>
        <summary style="cursor:pointer;font-size:14px;font-weight:600;">+ Add inquiry</summary>
        <form method="POST" action="{{ route('admin.inquiries.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3" style="margin-top:16px;">
            @csrf
            <div>
                <x-form.label for="name" required>Name</x-form.label>
                <x-form.input name="name" required />
            </div>
            <div>
                <x-form.label for="contact" required>Phone or email</x-form.label>
                <x-form.input name="contact" required />
            </div>
            <div>
                <x-form.label for="property_id">Property</x-form.label>
                <x-form.select name="property_id" placeholder="— None —" :options="$properties->mapWithKeys(fn ($p) => [$p->id => $p->reference_code.' · '.$p->title])" />
            </div>
            <div><x-form.label for="source" required>Lead source</x-form.label><x-form.select name="source" value="phone" :options="\App\Models\Inquiry::SOURCES" /></div>
            <div><x-form.label for="assigned_to">Assigned agent</x-form.label><x-form.select name="assigned_to" placeholder="— Unassigned —" :options="$agents->pluck('name', 'id')" /></div>
            <div><x-form.label for="follow_up_on">Follow-up date</x-form.label><x-form.input type="date" name="follow_up_on" /></div>
            <div class="sm:col-span-3">
                <x-form.label for="message">Message</x-form.label>
                <x-form.textarea name="message" :rows="3"></x-form.textarea>
            </div>
            <div><x-button variant="primary" type="submit">Add Inquiry</x-button></div>
        </form>
    </details>

    @php
        $tabs = ['all' => 'All', 'new' => 'New', 'unattended' => 'Unattended', 'attended' => 'Attended'];
    @endphp
    <div style="display:flex;gap:4px;background:rgba(255,255,255,0.7);border-radius:22px;padding:3px;width:fit-content;max-width:100%;flex-wrap:wrap;margin-bottom:16px;">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.inquiries.index', $key === 'all' ? [] : ['status' => $key]) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;{{ $status === $key ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">{{ $label }} {{ $counts[$key] }}</a>
        @endforeach
    </div>

    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px;font-size:12px;">
        <a href="{{ request()->fullUrlWithQuery(['source' => null, 'page' => null]) }}" @class(['chip', 'chip-active' => $source === ''])>Any source</a>
        @foreach(\App\Models\Inquiry::SOURCES as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['source' => $key, 'page' => null]) }}" @class(['chip', 'chip-active' => $source === $key])>{{ $label }}</a>
        @endforeach
    </div>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Contact</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Property</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Message</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Source</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Agent</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Follow-up</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Received</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inquiry)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:10px 16px;font-weight:600;">{{ $inquiry->name }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ $inquiry->contact }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ $inquiry->property?->title ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#334155;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $inquiry->message ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ \App\Models\Inquiry::SOURCES[$inquiry->source] ?? $inquiry->source }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ $inquiry->assignee?->name ?? '—' }}</td>
                        <td style="padding:10px 16px;white-space:nowrap;{{ $inquiry->followUpIsDue() ? 'color:#B42318;font-weight:600;' : 'color:#526071;' }}">{{ $inquiry->follow_up_on?->format('j M') ?? '—' }}</td>
                        <td style="padding:10px 16px;color:#526071;white-space:nowrap;">{{ $inquiry->created_at->diffForHumans() }}</td>
                        <td style="padding:10px 16px;">
                            <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}">
                                @csrf
                                <select name="status" data-autosubmit style="height:30px;border-radius:6px;border:1px solid #D3DCE6;font-size:12px;padding:0 6px;">
                                    <option value="new" @selected($inquiry->status === 'new')>New</option>
                                    <option value="unattended" @selected($inquiry->status === 'unattended')>Unattended</option>
                                    <option value="attended" @selected($inquiry->status === 'attended')>Attended</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="padding:16px;color:#526071;">No inquiries in this view.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">{{ $inquiries->links() }}</div>
@endsection
