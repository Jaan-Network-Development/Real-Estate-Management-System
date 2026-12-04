<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tab = $request->string('status')->value() ?: 'all';

        $counts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'noshow' => Booking::where('status', 'noshow')->count(),
        ];

        $query = Booking::with(['customer', 'property', 'agent']);
        if ($tab !== 'all') {
            $query->where('status', $tab);
        }

        $bookings = $query->latest('scheduled_at')->paginate(20)->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'tab' => $tab,
            'counts' => $counts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.bookings.create', [
            'booking' => new Booking,
            'customers' => Customer::orderBy('name')->get(),
            'properties' => Property::orderBy('title')->get(),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $customerId = $request->input('customer_id');

        if (! $customerId) {
            $customer = Customer::create([
                'name' => $request->input('new_customer_name'),
                'phone' => $request->input('new_customer_phone'),
                'email' => $request->input('new_customer_email'),
            ]);
            $customerId = $customer->id;
        }

        Booking::create([
            ...$request->safe()->only(['property_id', 'agent_id', 'scheduled_at', 'channel', 'status', 'notes']),
            'customer_id' => $customerId,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking created.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking): View
    {
        return view('admin.bookings.edit', [
            'booking' => $booking,
            'properties' => Property::orderBy('title')->get(),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->validated());

        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Booking confirmed.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    public function complete(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'completed']);

        return back()->with('success', 'Booking marked as completed.');
    }

    public function reschedule(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate(['scheduled_at' => ['required', 'date']]);

        $booking->update([
            'scheduled_at' => $request->input('scheduled_at'),
            'status' => 'confirmed',
        ]);

        return back()->with('success', 'Booking rescheduled.');
    }
}
