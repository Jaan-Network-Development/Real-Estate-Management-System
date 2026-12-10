<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingController extends Controller
{
    private const WITH = ['customer', 'property', 'agent'];

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:pending,confirmed,completed,cancelled,noshow']]);

        $query = Booking::with(self::WITH);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return BookingResource::collection($query->latest('scheduled_at')->paginate(20)->withQueryString());
    }

    public function show(Booking $booking): BookingResource
    {
        return new BookingResource($booking->load(self::WITH));
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $customerId = $request->input('customer_id') ?: Customer::create([
            'name' => $request->input('new_customer_name'),
            'phone' => $request->input('new_customer_phone'),
            'email' => $request->input('new_customer_email'),
        ])->id;

        $booking = Booking::create([
            ...$request->safe()->only(['property_id', 'agent_id', 'scheduled_at', 'channel', 'status', 'notes']),
            'customer_id' => $customerId,
        ]);

        return (new BookingResource($booking->load(self::WITH)))->response()->setStatusCode(201);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): BookingResource
    {
        $booking->update($request->validated());

        return new BookingResource($booking->load(self::WITH));
    }

    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json(['message' => 'Booking deleted.']);
    }

    public function confirm(Booking $booking): BookingResource
    {
        return $this->setStatus($booking, 'confirmed');
    }

    public function cancel(Booking $booking): BookingResource
    {
        return $this->setStatus($booking, 'cancelled');
    }

    public function complete(Booking $booking): BookingResource
    {
        return $this->setStatus($booking, 'completed');
    }

    public function reschedule(Request $request, Booking $booking): BookingResource
    {
        $request->validate(['scheduled_at' => ['required', 'date']]);

        $booking->update(['scheduled_at' => $request->input('scheduled_at'), 'status' => 'confirmed']);

        return new BookingResource($booking->load(self::WITH));
    }

    private function setStatus(Booking $booking, string $status): BookingResource
    {
        $booking->update(['status' => $status]);

        return new BookingResource($booking->load(self::WITH));
    }
}
