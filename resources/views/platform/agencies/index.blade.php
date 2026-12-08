@extends('layouts.platform')
@section('title', 'Agencies')
@section('content')
    <x-page-header title="Agencies">
        <x-button tag="a" href="{{ route('platform.agencies.create') }}">+ Add Agency</x-button>
    </x-page-header>
    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <tr style="text-align:left;color:#526071;">
                @foreach(['Agency', 'Plan', 'Users', 'Properties', 'Status', 'Subscription ends', ''] as $heading)
                    <th style="padding:12px 16px;">{{ $heading }}</th>
                @endforeach
            </tr>
            @forelse($agencies as $agency)
                <tr style="border-top:1px solid #D3DCE6;">
                    <td style="padding:10px 16px;">{{ $agency->name }}</td>
                    <td style="padding:10px 16px;">{{ $agency->plan?->name ?? '—' }}</td>
                    <td style="padding:10px 16px;">{{ $agency->users_count }}</td>
                    <td style="padding:10px 16px;">{{ $agency->properties_count }}</td>
                    <td style="padding:10px 16px;">{{ $agency->isSuspended() ? 'Suspended' : ($agency->hasActiveSubscription() ? 'Active' : 'Expired (read-only)') }}</td>
                    <td style="padding:10px 16px;">{{ $agency->subscription_ends_at?->format('d M Y') ?? 'No end date' }}</td>
                    <td style="padding:10px 16px;"><a href="{{ route('platform.agencies.edit', $agency) }}" class="pill-action">Manage</a></td>
                </tr>
            @empty
                <tr><td colspan="7" style="padding:16px;color:#526071;">No agencies yet.</td></tr>
            @endforelse
        </table>
    </x-card>
    <div style="margin-top:16px;">{{ $agencies->links() }}</div>
@endsection
