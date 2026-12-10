<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Http\Resources\PropertyResource;
use App\Models\Booking;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $now = Carbon::now();
        $soldThisYear = (float) Property::where('status', 'sold')->where('sold_at', '>=', $now->copy()->startOfYear())->sum('price');
        $target = (float) Setting::get('annual_sales_target');

        $upcoming = Booking::with(['customer', 'property', 'agent'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_at', '>=', $now->copy()->startOfDay())
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $newProperties = Property::with(['location', 'images', 'agent'])->latest('listed_date')->latest('id')->take(5)->get();

        return response()->json(['data' => [
            'properties' => [
                'total' => Property::count(),
                'available' => Property::where('status', 'available')->count(),
                'reserved' => Property::where('status', 'reserved')->count(),
                'sold' => Property::where('status', 'sold')->count(),
            ],
            'bookings' => [
                'today' => Booking::whereDate('scheduled_at', $now->toDateString())->where('status', '!=', 'cancelled')->count(),
                'this_month' => Booking::where('status', '!=', 'cancelled')
                    ->whereBetween('scheduled_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])->count(),
                'pending' => Booking::where('status', 'pending')->count(),
            ],
            'inquiries' => [
                'active' => Inquiry::whereIn('status', ['new', 'unattended'])->count(),
                'unattended' => Inquiry::where('status', 'unattended')->count(),
            ],
            'sales' => [
                'value_sold_this_year' => $soldThisYear,
                'annual_target' => $target,
                'target_percent' => $target > 0 ? round($soldThisYear / $target * 100, 1) : null,
            ],
            'upcoming_bookings' => BookingResource::collection($upcoming),
            'new_properties' => PropertyResource::collection($newProperties),
        ]]);
    }
}
