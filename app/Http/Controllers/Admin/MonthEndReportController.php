<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CallLog;
use App\Models\Inquiry;
use App\Models\Leave;
use App\Models\Property;
use App\Models\ReportComment;
use App\Models\User;
use App\Support\WorkingDays;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MonthEndReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m'], 'user' => ['nullable', 'integer']]);

        $start = Carbon::createFromFormat('!Y-m', $request->input('month') ?: now()->format('Y-m'));
        $end = $start->copy()->endOfMonth();
        $member = $this->member($request);
        $own = fn (string $column) => fn (Builder $query) => $query->when($member, fn (Builder $q) => $q->where($column, $member->id));

        $calls = CallLog::query()->tap($own('user_id'))->whereBetween('called_at', [$start, $end])
            ->selectRaw('outcome, count(*) as total')->groupBy('outcome')->pluck('total', 'outcome');

        $acquired = Property::query()->tap($own('agent_id'))
            ->whereDate('listed_date', '>=', $start)->whereDate('listed_date', '<=', $end)
            ->get(['type', 'listing_type'])->countBy(fn (Property $p) => "{$p->type}.{$p->listing_type}");

        // Attendance is derived: weekdays so far in the month, less recorded leave.
        $until = $end->copy()->min(today());
        $staff = $member ? 1 : User::inCurrentAgency()->where('role', 'agent')->count();
        $workingDays = $start->lte($until) ? WorkingDays::between($start, $until) * $staff : 0;
        $absent = $start->lte($until) ? WorkingDays::onLeave(
            Leave::query()->tap($own('user_id'))
                ->when(! $member, fn (Builder $q) => $q->whereIn('user_id', User::inCurrentAgency()->where('role', 'agent')->select('id')))
                ->get(),
            $start,
            $until
        ) : 0;

        return view('admin.reports.month-end', [
            'month' => $start,
            'member' => $member,
            'members' => $request->user()->isAdmin() ? User::inCurrentAgency()->orderBy('name')->get() : collect(),
            'leads' => Inquiry::whereBetween('created_at', [$start, $end])->count(),
            'opportunities' => Booking::query()->tap($own('agent_id'))->whereBetween('scheduled_at', [$start, $end])->count(),
            'calls' => collect(['positive', 'negative', 'unresponsive'])->mapWithKeys(fn (string $o) => [$o => (int) ($calls[$o] ?? 0)]),
            'acquired' => $acquired,
            'closed' => Property::query()->tap($own('agent_id'))->where('status', 'sold')->whereDate('sold_at', '>=', $start)->whereDate('sold_at', '<=', $end)->count(),
            'pending' => Property::query()->tap($own('agent_id'))->where('status', 'reserved')->count(),
            'present' => max(0, $workingDays - $absent),
            'absent' => min($absent, $workingDays),
            'comment' => $member ? ReportComment::where(['user_id' => $member->id, 'month' => $start->format('Y-m')])->value('comment') : null,
        ]);
    }

    public function comment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'user' => ['nullable', 'integer'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $member = $this->member($request);
        abort_unless($member !== null, 422);

        ReportComment::updateOrCreate(['user_id' => $member->id, 'month' => $data['month']], ['comment' => $data['comment']]);

        return back()->with('success', 'Comment saved.');
    }

    /**
     * Agents only ever see their own figures. Admins see the agency, or one member of it.
     */
    private function member(Request $request): ?User
    {
        if (! $request->user()->isAdmin()) {
            return $request->user();
        }

        return $request->integer('user') ? User::query()->inCurrentAgency()->findOrFail($request->integer('user')) : null;
    }
}
