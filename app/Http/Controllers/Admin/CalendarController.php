<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->string('month')->value()
            ? Carbon::createFromFormat('Y-m', $request->string('month')->value())->startOfMonth()
            : Carbon::now()->startOfMonth();

        $gridStart = $month->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $bookings = Booking::with(['property', 'agent', 'customer'])
            ->whereBetween('scheduled_at', [$gridStart->copy()->startOfDay(), $gridEnd->copy()->endOfDay()])
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->scheduled_at->format('Y-m-d'));

        $leaves = Leave::with('user')
            ->whereDate('starts_on', '<=', $gridEnd)
            ->whereDate('ends_on', '>=', $gridStart)
            ->get();

        $days = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $days[] = [
                'date' => $cursor->copy(),
                'inMonth' => $cursor->month === $month->month,
                'isToday' => $cursor->isToday(),
                'bookings' => $bookings->get($cursor->format('Y-m-d'), collect()),
                'leaves' => $leaves->filter(fn (Leave $leave) => $cursor->betweenIncluded($leave->starts_on, $leave->ends_on)),
            ];
            $cursor->addDay();
        }

        return view('admin.calendar.index', [
            'month' => $month,
            'days' => $days,
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
            'prevMonth' => $month->copy()->subMonthNoOverflow()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonthNoOverflow()->format('Y-m'),
        ]);
    }
}
