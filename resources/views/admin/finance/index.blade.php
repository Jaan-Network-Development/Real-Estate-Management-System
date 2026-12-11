@extends('layouts.admin')

@section('title', 'Finance')

@section('content')
    <x-page-header title="Commissions & Expenses" :crumbs="['Admin', 'Insights', 'Finance']" subtitle="A record of money earned and spent. Not a replacement for your accounting books." />

    <form method="GET" style="display:flex;gap:10px;align-items:center;margin-bottom:16px;">
        <x-form.input type="month" name="month" :value="$month->format('Y-m')" aria-label="Month" />
        <x-button variant="secondary" type="submit">Show</x-button>
    </form>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4" style="margin-bottom:16px;">
        @foreach([...collect(\App\Models\FinanceEntry::TYPES)->map(fn ($label, $key) => [$label, (float) ($totals[$key] ?? 0)])->values(), ['Net', $net]] as [$label, $total])
            <div class="glass p-4">
                <div style="font-size:12px;color:#526071;">{{ $label }}</div>
                <div class="num" style="font-size:20px;font-weight:700;">LKR {{ number_format($total, 2) }}</div>
            </div>
        @endforeach
    </div>

    <details class="glass p-4" style="margin-bottom:16px;" @if($errors->any()) open @endif>
        <summary style="cursor:pointer;font-size:14px;font-weight:600;">+ Add entry</summary>
        <form method="POST" action="{{ route('admin.finance.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3" style="margin-top:16px;">
            @csrf
            <div>
                <x-form.label for="type" required>Type</x-form.label>
                <x-form.select name="type" :options="\App\Models\FinanceEntry::TYPES" />
            </div>
            <div>
                <x-form.label for="amount" required>Amount (LKR)</x-form.label>
                <x-form.input type="number" step="0.01" min="0.01" name="amount" required />
            </div>
            <div>
                <x-form.label for="entry_date" required>Date</x-form.label>
                <x-form.input type="date" name="entry_date" :value="now()->format('Y-m-d')" required />
            </div>
            <div class="sm:col-span-3">
                <x-form.label for="description" required>Description</x-form.label>
                <x-form.input name="description" required />
            </div>
            <div>
                <x-form.label for="property_id">Property (optional)</x-form.label>
                <x-form.select name="property_id" placeholder="— None —" :options="$properties->mapWithKeys(fn ($p) => [$p->id => $p->reference_code.' · '.$p->title])" />
            </div>
            <div>
                <x-form.label for="agent_id">Staff member (optional)</x-form.label>
                <x-form.select name="agent_id" placeholder="— None —" :options="$agents->pluck('name', 'id')" />
            </div>
            <div style="align-self:end;"><x-button variant="primary" type="submit">Record</x-button></div>
        </form>
    </details>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    @foreach(['Date', 'Type', 'Description', 'Property', 'Staff', 'Amount (LKR)', ''] as $heading)
                        <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:10px 16px;white-space:nowrap;">{{ $entry->entry_date->format('j M Y') }}</td>
                        <td style="padding:10px 16px;">{{ \App\Models\FinanceEntry::TYPES[$entry->type] }}</td>
                        <td style="padding:10px 16px;">{{ $entry->description }}</td>
                        <td style="padding:10px 16px;">{{ $entry->property?->reference_code ?? '—' }}</td>
                        <td style="padding:10px 16px;">{{ $entry->agent?->name ?? '—' }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ number_format((float) $entry->amount, 2) }}</td>
                        <td style="padding:10px 16px;">
                            @if($entry->reversal)
                                <span style="color:#526071;">Reversed</span>
                            @elseif(! $entry->reverses_id)
                                <form method="POST" action="{{ route('admin.finance.reverse', $entry) }}" data-confirm="Reverse this entry?">
                                    @csrf
                                    <button type="submit" style="font-size:12px;color:#B42318;">Reverse</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:16px;color:#526071;">No entries this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div style="margin-top:20px;">{{ $entries->links() }}</div>
@endsection
