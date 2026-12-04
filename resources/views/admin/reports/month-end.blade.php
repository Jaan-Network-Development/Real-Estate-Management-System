@extends('layouts.admin')
@section('title', 'Month End Report')
@section('content')
    <x-breadcrumb :items="['Admin', 'Insights', 'Month End Report']" />
    <h1 style="font-size:24px;font-weight:600;margin:0 0 16px;">Month End Report — {{ $month->format('F Y') }} · {{ $member?->name ?? 'Whole agency' }}</h1>

    <form method="GET" action="{{ route('admin.month-end.index') }}" style="display:flex;gap:10px;margin-bottom:20px;">
        <div><x-form.input type="month" name="month" :value="$month->format('Y-m')" /></div>
        @if($members->isNotEmpty())
            <div style="width:220px;"><x-form.select name="user" :value="$member?->id" placeholder="Whole agency" :options="$members->pluck('name', 'id')" /></div>
        @endif
        <x-button type="submit">Show</x-button>
    </form>

    @php
        $panels = [
            'Sales' => ['Sales leads (agency inquiries)' => $leads, 'Sales opportunities (appointments)' => $opportunities],
            'Calls made' => ['Positive response' => $calls['positive'], 'Negative response' => $calls['negative'], 'Unresponsive' => $calls['unresponsive']],
            'Sales performance' => ['Closed deals' => $closed, 'Pending deals (reserved now)' => $pending],
            'Attendance (weekdays, from recorded leave)' => ['Present' => $present, 'Absent' => $absent],
        ];
        foreach (['house' => 'Houses', 'apartment' => 'Apartments', 'condominium' => 'Condominiums', 'land' => 'Lands', 'villa' => 'Villas', 'commercial' => 'Commercial'] as $type => $label) {
            $panels['Properties acquired'][$label.' — sale'] = $acquired[$type.'.sale'] ?? 0;
            $panels['Properties acquired'][$label.' — rent'] = $acquired[$type.'.rent'] ?? 0;
        }
    @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
        @foreach($panels as $title => $rows)
            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">{{ $title }}</div>
                @foreach($rows as $label => $value)
                    <div style="font-size:13px;margin-bottom:8px;">
                        <div style="display:flex;justify-content:space-between;"><span>{{ $label }}</span><span>{{ $value }}</span></div>
                        <div style="height:8px;background:#F0F2F1;border-radius:4px;"><div style="height:8px;border-radius:4px;background:#0B6B4F;width:{{ round($value / max(1, array_sum($rows)) * 100) }}%;"></div></div>
                    </div>
                @endforeach
            </x-card>
        @endforeach

        @if($member)
            <x-card>
                <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Comments</div>
                <form method="POST" action="{{ route('admin.month-end.comment') }}">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                    <input type="hidden" name="user" value="{{ $member->id }}">
                    <x-form.textarea name="comment" :rows="5">{{ $comment }}</x-form.textarea>
                    <div style="margin-top:10px;"><x-button type="submit">Save comment</x-button></div>
                </form>
            </x-card>
        @endif
    </div>
@endsection
