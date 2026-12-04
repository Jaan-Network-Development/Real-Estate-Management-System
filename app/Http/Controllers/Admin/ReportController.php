<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Location;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $type = request()->string('type')->value() ?: 'property-status';
        $type = in_array($type, ['property-status', 'sales-summary', 'agent-performance', 'booking-report', 'inventory-ageing'], true)
            ? $type
            : 'property-status';

        return view('admin.reports.index', [
            'type' => $type,
            'data' => match ($type) {
                'property-status' => $this->propertyStatus(),
                'sales-summary' => $this->salesSummary(),
                'agent-performance' => $this->agentPerformance(),
                'booking-report' => $this->bookingReport(),
                'inventory-ageing' => $this->inventoryAgeing(),
            },
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function propertyStatus(): array
    {
        $totalListed = Property::count();
        $available = Property::where('status', 'available')->count();
        $reserved = Property::where('status', 'reserved')->count();
        $sold = Property::where('status', 'sold')->count();

        $byType = collect(['land', 'house', 'apartment', 'condominium', 'villa', 'commercial'])
            ->map(fn (string $type) => ['type' => $type, 'count' => Property::where('type', $type)->count()]);

        $byLocation = Location::query()
            ->withCount([
                'properties as available_count' => fn ($q) => $q->where('status', 'available'),
                'properties as reserved_count' => fn ($q) => $q->where('status', 'reserved'),
                'properties as sold_count' => fn ($q) => $q->where('status', 'sold'),
            ])
            ->whereHas('properties', fn ($q) => $q->whereIn('status', ['available', 'reserved', 'sold']))
            ->orderByDesc('available_count')
            ->take(8)
            ->get();

        return compact('totalListed', 'available', 'reserved', 'sold', 'byType', 'byLocation');
    }

    /**
     * @return array<string, mixed>
     */
    private function salesSummary(): array
    {
        $now = Carbon::now();
        $totalRevenue = (float) Property::where('status', 'sold')->sum('price');
        $dealsClosed = Property::where('status', 'sold')->count();
        $avgDealSize = $dealsClosed > 0 ? $totalRevenue / $dealsClosed : 0;

        $thisYear = (float) Property::where('status', 'sold')->whereYear('sold_at', $now->year)->sum('price');
        $lastYear = (float) Property::where('status', 'sold')->whereYear('sold_at', $now->year - 1)->sum('price');
        $yoyGrowth = $lastYear > 0 ? round((($thisYear - $lastYear) / $lastYear) * 100, 1) : null;

        $months = collect(range(11, 0))->map(function (int $offset) {
            $month = Carbon::now()->subMonthsNoOverflow($offset);
            $deals = Property::where('status', 'sold')->whereYear('sold_at', $month->year)->whereMonth('sold_at', $month->month)->count();
            $revenue = (float) Property::where('status', 'sold')->whereYear('sold_at', $month->year)->whereMonth('sold_at', $month->month)->sum('price');

            return ['label' => $month->format('M Y'), 'deals' => $deals, 'revenue' => $revenue];
        });

        $recentMonths = $months->slice(-6)->values();
        $maxRevenue = max(1, $months->max('revenue'));

        return compact('totalRevenue', 'dealsClosed', 'avgDealSize', 'yoyGrowth', 'months', 'recentMonths', 'maxRevenue');
    }

    /**
     * @return array<string, mixed>
     */
    private function agentPerformance(): array
    {
        $agents = User::inCurrentAgency()->where('role', 'agent')
            ->withCount([
                'bookings',
                'bookings as viewings' => fn ($q) => $q->whereIn('status', ['confirmed', 'completed']),
            ])
            ->get()
            ->map(function (User $agent) {
                $closings = Booking::where('agent_id', $agent->id)->where('status', 'completed')->count();
                $agent->closings = $closings;
                $agent->conversion = $agent->viewings > 0 ? round($closings / $agent->viewings * 100) : 0;
                $agent->value_closed = (float) Property::where('agent_id', $agent->id)->where('status', 'sold')->sum('price');

                return $agent;
            })
            ->sortByDesc('value_closed')
            ->values();

        $maxValue = max(1, $agents->max('value_closed'));

        return compact('agents', 'maxValue');
    }

    /**
     * @return array<string, mixed>
     */
    private function bookingReport(): array
    {
        $slots = ['9', '12', '15', '18'];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        $bookings = Booking::all(['scheduled_at']);
        $maxCell = 1;
        $heatmap = [];
        foreach ($slots as $hour) {
            foreach ($days as $i => $day) {
                $count = $bookings->filter(function (Booking $b) use ($hour, $i) {
                    return (int) $b->scheduled_at->format('N') === $i + 1
                        && (int) $b->scheduled_at->format('G') >= (int) $hour
                        && (int) $b->scheduled_at->format('G') < (int) $hour + 3;
                })->count();
                $heatmap[$hour][$day] = $count;
                $maxCell = max($maxCell, $count);
            }
        }

        $byChannel = collect(['app', 'portal', 'phone'])->map(function (string $channel) {
            $bookings = Booking::where('channel', $channel);

            return [
                'channel' => $channel,
                'bookings' => (clone $bookings)->count(),
                'completed' => (clone $bookings)->where('status', 'completed')->count(),
                'noshow' => (clone $bookings)->where('status', 'noshow')->count(),
            ];
        });

        return compact('slots', 'days', 'heatmap', 'maxCell', 'byChannel');
    }

    /**
     * @return array<string, mixed>
     */
    private function inventoryAgeing(): array
    {
        $properties = Property::all(['id', 'title', 'location_id', 'listed_date', 'sold_at', 'status'])->load('location');

        $daysOnMarket = $properties->map(function (Property $property) {
            $end = $property->status === 'sold' && $property->sold_at ? $property->sold_at : Carbon::now();

            return [
                'property' => $property,
                'days' => $property->listed_date->diffInDays($end),
            ];
        });

        $avgDays = $daysOnMarket->count() ? round($daysOnMarket->avg('days')) : 0;
        $over180 = $daysOnMarket->filter(fn ($d) => $d['days'] > 180 && $d['property']->status !== 'sold')->count();

        $soldFast = $properties->where('status', 'sold')->filter(fn (Property $p) => $p->sold_at && $p->listed_date->diffInDays($p->sold_at) <= 30)->count();
        $soldTotal = $properties->where('status', 'sold')->count();
        $soldWithin30Pct = $soldTotal > 0 ? round($soldFast / $soldTotal * 100) : 0;

        $buckets = ['0-30' => 0, '31-60' => 0, '61-90' => 0, '91-180' => 0, '>180' => 0];
        foreach ($daysOnMarket as $d) {
            $days = $d['days'];
            $key = match (true) {
                $days <= 30 => '0-30',
                $days <= 60 => '31-60',
                $days <= 90 => '61-90',
                $days <= 180 => '91-180',
                default => '>180',
            };
            $buckets[$key]++;
        }

        $longestListed = $daysOnMarket
            ->filter(fn ($d) => $d['property']->status !== 'sold')
            ->sortByDesc('days')
            ->take(5)
            ->values();

        return compact('avgDays', 'over180', 'soldWithin30Pct', 'buckets', 'longestListed');
    }
}
