<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Leave;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);

        $from = Carbon::parse($data['from'])->startOfDay();
        $to = Carbon::parse($data['to'])->endOfDay();

        abort_if($from->diffInDays($to) > 62, 422, 'The range may not exceed 62 days.');

        $bookings = Booking::with(['customer', 'property', 'agent'])
            ->whereBetween('scheduled_at', [$from, $to])
            ->orderBy('scheduled_at')
            ->get();

        $leaves = Leave::with('user')
            ->whereDate('starts_on', '<=', $to)
            ->whereDate('ends_on', '>=', $from)
            ->get()
            ->map(fn (Leave $leave) => [
                'id' => $leave->id,
                'user' => $leave->user?->name,
                'type' => $leave->type,
                'starts_on' => $leave->starts_on->toDateString(),
                'ends_on' => $leave->ends_on->toDateString(),
            ]);

        return response()->json(['data' => [
            'bookings' => BookingResource::collection($bookings),
            'leaves' => $leaves,
        ]]);
    }
}
