@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <x-page-header title="Reports" :crumbs="['Admin', 'Insights', 'Reports']" />

    @php
        $tabs = [
            'property-status' => 'Property Status',
            'sales-summary' => 'Sales Summary',
            'agent-performance' => 'Agent Performance',
            'booking-report' => 'Booking Report',
            'inventory-ageing' => 'Inventory Ageing',
        ];
    @endphp
    <div style="display:flex;gap:4px;background:rgba(255,255,255,0.7);border-radius:22px;padding:3px;width:fit-content;margin-bottom:20px;flex-wrap:wrap;">
        <a href="{{ route('admin.month-end.index') }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;color:#0369A1;">Month End →</a>
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.reports.index', ['type' => $key]) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;{{ $type === $key ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">{{ $label }}</a>
        @endforeach
    </div>

    @include('admin.reports._'.str_replace('-', '_', $type), ['data' => $data])
@endsection
