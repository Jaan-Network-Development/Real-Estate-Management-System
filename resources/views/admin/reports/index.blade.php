@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <x-breadcrumb :items="['Admin', 'Insights', 'Reports']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 20px;">Reports</h1>

    @php
        $tabs = [
            'property-status' => 'Property Status',
            'sales-summary' => 'Sales Summary',
            'agent-performance' => 'Agent Performance',
            'booking-report' => 'Booking Report',
            'inventory-ageing' => 'Inventory Ageing',
        ];
    @endphp
    <div style="display:flex;gap:4px;background:#F0F2F1;border-radius:8px;padding:2px;width:fit-content;margin-bottom:20px;flex-wrap:wrap;">
        <a href="{{ route('admin.month-end.index') }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;color:#0B6B4F;">Month End →</a>
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.reports.index', ['type' => $key]) }}" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;{{ $type === $key ? 'background:#FFFFFF;color:#0E1512;box-shadow:0 1px 2px rgba(14,21,18,0.08);' : 'color:#808B86;' }}">{{ $label }}</a>
        @endforeach
    </div>

    @include('admin.reports._'.str_replace('-', '_', $type), ['data' => $data])
@endsection
