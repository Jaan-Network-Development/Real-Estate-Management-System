<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinanceEntry;
use App\Models\Property;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = Carbon::createFromFormat('!Y-m', $request->string('month')->value() ?: now()->format('Y-m'));
        $period = FinanceEntry::query()
            ->whereDate('entry_date', '>=', $month)
            ->whereDate('entry_date', '<=', $month->copy()->endOfMonth());

        $totals = (clone $period)->toBase()->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type');

        return view('admin.finance.index', [
            'month' => $month,
            'entries' => $period->with(['property', 'agent', 'reversal'])->orderByDesc('entry_date')->orderByDesc('id')->paginate(30)->withQueryString(),
            'totals' => $totals,
            'net' => (float) ($totals['commission'] ?? 0) + (float) ($totals['income'] ?? 0) - (float) ($totals['expense'] ?? 0),
            'properties' => Property::orderBy('reference_code')->get(['id', 'title', 'reference_code']),
            'agents' => User::inCurrentAgency()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(FinanceEntry::TYPES))],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:999999999999'],
            'entry_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'property_id' => ['nullable', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'agent_id' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
        ]);

        FinanceEntry::create([...$data, 'created_by' => $request->user()->id]);

        return back()->with('success', 'Entry recorded.');
    }

    public function reverse(Request $request, FinanceEntry $entry): RedirectResponse
    {
        if ($entry->reverses_id !== null || $entry->reversal()->exists()) {
            return back()->with('error', 'This entry cannot be reversed.');
        }

        try {
            FinanceEntry::create([
                ...$entry->only(['type', 'property_id', 'agent_id']),
                'description' => mb_substr('Reversal: '.$entry->description, 0, 255),
                'amount' => '-'.$entry->amount,
                'entry_date' => $entry->entry_date,
                'created_by' => $request->user()->id,
                'reverses_id' => $entry->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', 'This entry has already been reversed.');
        }

        return back()->with('success', 'Entry reversed.');
    }
}
