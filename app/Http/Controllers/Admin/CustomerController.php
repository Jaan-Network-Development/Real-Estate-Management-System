<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inquiry;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Validation\Rule;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::withCount('bookings');

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return view('admin.customers.index', [
            'customers' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'filters' => $request->only('q'),
        ]);
    }

    public function create(): View
    {
        return view('admin.customers.create', ['customer' => new Customer, 'agents' => User::inCurrentAgency()->orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'source' => ['nullable', Rule::in(array_keys(Inquiry::SOURCES))],
            'preferred_contact' => ['nullable', Rule::in(array_keys(Customer::CONTACT_METHODS))],
            'lead_status' => ['nullable', Rule::in(array_keys(Customer::LEAD_STATUSES))],
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'follow_up_on' => ['nullable', 'date'],
        ]);

        Customer::create($data + ['lead_status' => 'new']);

        return redirect()->route('admin.customers.index')->with('success', 'Customer added.');
    }

    public function edit(Customer $customer): View
    {
        $customer->load('bookings.property');

        return view('admin.customers.edit', ['customer' => $customer, 'agents' => User::inCurrentAgency()->orderBy('name')->get(['id', 'name']), 'locations' => Location::orderBy('name')->get()]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'source' => ['nullable', Rule::in(array_keys(Inquiry::SOURCES))],
            'preferred_contact' => ['nullable', Rule::in(array_keys(Customer::CONTACT_METHODS))],
            'lead_status' => ['nullable', Rule::in(array_keys(Customer::LEAD_STATUSES))],
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'follow_up_on' => ['nullable', 'date'],
        ]);

        $customer->update($data);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted.');
    }
}
