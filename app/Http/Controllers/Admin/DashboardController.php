<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FacebookPost;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProperties = Property::count();
        $available = Property::where('status', 'available')->count();
        $reserved = Property::where('status', 'reserved')->count();
        $sold = Property::where('status', 'sold')->count();

        $now = Carbon::now();
        $thisMonthStart = $now->copy()->startOfMonth();
        $lastMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        $bookingsThisMonth = Booking::where('status', '!=', 'cancelled')->whereBetween('scheduled_at', [$thisMonthStart, $now->copy()->endOfMonth()])->count();
        $bookingsLastMonth = Booking::where('status', '!=', 'cancelled')->whereBetween('scheduled_at', [$lastMonthStart, $lastMonthEnd])->count();
        $bookingsDelta = $bookingsLastMonth > 0
            ? round((($bookingsThisMonth - $bookingsLastMonth) / $bookingsLastMonth) * 100, 1)
            : null;

        $valueSoldThisMonth = (float) Property::where('status', 'sold')->where('sold_at', '>=', $thisMonthStart)->sum('price');
        $valueSoldLastMonth = (float) Property::where('status', 'sold')->whereBetween('sold_at', [$lastMonthStart, $lastMonthEnd])->sum('price');
        $valueSoldDelta = $valueSoldLastMonth > 0
            ? round((($valueSoldThisMonth - $valueSoldLastMonth) / $valueSoldLastMonth) * 100, 1)
            : null;

        $valueSoldThisYear = (float) Property::where('status', 'sold')->where('sold_at', '>=', $now->copy()->startOfYear())->sum('price');
        $annualTarget = (float) Setting::get('annual_sales_target');

        $activeInquiries = Inquiry::whereIn('status', ['new', 'unattended'])->count();
        $unattendedInquiries = Inquiry::where('status', 'unattended')->count();

        $months = collect(range(11, 0))->map(function (int $offset) {
            $month = Carbon::now()->subMonthsNoOverflow($offset);

            return [
                'label' => $month->format('M'),
                'bookings' => Booking::where('status', '!=', 'cancelled')->whereYear('scheduled_at', $month->year)->whereMonth('scheduled_at', $month->month)->count(),
                'value_sold' => (float) Property::where('status', 'sold')->whereYear('sold_at', $month->year)->whereMonth('sold_at', $month->month)->sum('price'),
            ];
        });
        $maxBookings = max(1, $months->max('bookings'));
        $maxValueSold = max(1, $months->max('value_sold'));

        $recentBookings = Booking::with(['customer', 'property'])->latest('scheduled_at')->take(5)->get();

        $topAgents = User::inCurrentAgency()->where('role', 'agent')
            ->withCount('bookings')
            ->get()
            ->map(function (User $agent) {
                $agent->value_closed = (float) Property::where('agent_id', $agent->id)->where('status', 'sold')->sum('price');

                return $agent;
            })
            ->sortByDesc('value_closed')
            ->take(4)
            ->values();
        $maxAgentValue = max(1, $topAgents->max('value_closed'));

        $newProperties = Property::with(['location', 'images'])->latest('listed_date')->take(4)->get();

        $activity = collect()
            ->merge(Property::with('agent')->latest('created_at')->take(2)->get()->map(fn (Property $p) => [
                'color' => '#0B6B4F',
                'text' => e($p->agent?->name ?? 'An agent').' listed <strong>'.e($p->title).'</strong>',
                'at' => $p->created_at,
            ]))
            ->merge(Booking::with(['customer'])->where('status', 'confirmed')->latest('updated_at')->take(2)->get()->map(fn (Booking $b) => [
                'color' => '#155E8F',
                'text' => '<strong>'.e($b->customer->name).'</strong> confirmed a booking',
                'at' => $b->updated_at,
            ]))
            ->merge(FacebookPost::with('property')->where('status', 'published')->latest('published_at')->take(2)->get()->map(fn (FacebookPost $f) => [
                'color' => '#155E8F',
                'text' => 'Facebook post published for <strong>'.e($f->property->title ?? 'a listing').'</strong>',
                'at' => $f->published_at,
            ]))
            ->sortByDesc('at')
            ->take(4)
            ->values();

        $me = auth()->user();
        $myTasks = \App\Models\Task::open()->where('due_on', '<=', today())->when(! $me->isAdmin(), fn ($q) => $q->where('user_id', $me->id))->orderBy('due_on')->take(6)->get();
        $followUps = Inquiry::where('status', '!=', 'attended')->whereNotNull('follow_up_on')->where('follow_up_on', '<=', today())->orderBy('follow_up_on')->take(6)->get();

        return view('admin.dashboard.index', [
            'myTasks' => $myTasks,
            'followUps' => $followUps,
            'totalProperties' => $totalProperties,
            'available' => $available,
            'reserved' => $reserved,
            'sold' => $sold,
            'bookingsThisMonth' => $bookingsThisMonth,
            'bookingsLastMonth' => $bookingsLastMonth,
            'bookingsDelta' => $bookingsDelta,
            'valueSoldThisYear' => $valueSoldThisYear,
            'annualTarget' => $annualTarget,
            'targetPct' => $annualTarget > 0 ? round($valueSoldThisYear / $annualTarget * 100, 1) : null,
            'valueSoldDelta' => $valueSoldDelta,
            'activeInquiries' => $activeInquiries,
            'unattendedInquiries' => $unattendedInquiries,
            'months' => $months,
            'maxBookings' => $maxBookings,
            'maxValueSold' => $maxValueSold,
            'recentBookings' => $recentBookings,
            'topAgents' => $topAgents,
            'maxAgentValue' => $maxAgentValue,
            'newProperties' => $newProperties,
            'activity' => $activity,
        ]);
    }
}
