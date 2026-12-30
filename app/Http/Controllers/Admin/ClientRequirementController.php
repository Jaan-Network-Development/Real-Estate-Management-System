<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\Customer;
use App\Models\CustomerNote;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientRequirementController extends Controller
{
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'listing_type' => ['nullable', 'in:sale,rent'],
            'property_type' => ['nullable', 'in:house,apartment,land,condominium,villa,commercial'],
            'location_id' => ['nullable', Rule::exists('locations', 'id')->where('agency_id', Tenancy::id())],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'furnishing' => ['nullable', 'in:furnished,unfurnished'],
            'size_value' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'size_unit' => ['nullable', 'in:sqft,sqm'],
            'floor' => ['nullable', 'integer', 'min:0', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'parking' => ['nullable', 'integer', 'min:0', 'max:100'],
            'maintenance_fee' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'features' => ['nullable', 'array'],
            'features.*' => ['in:'.implode(',', array_keys(Customer::FEATURES))],
        ]);

        $customer->update(['requirements' => array_filter($data, fn ($value) => $value !== null)]);

        return back()->with('success', 'Requirements saved.');
    }

    public function storeCall(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate(['outcome' => ['required', 'in:positive,negative,unresponsive']]);

        CallLog::create([...$data, 'customer_id' => $customer->id, 'user_id' => $request->user()->id, 'called_at' => now()]);

        return back()->with('success', 'Call logged.');
    }

    public function storeNote(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(array_keys(CustomerNote::KINDS))],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        CustomerNote::create([...$data, 'customer_id' => $customer->id, 'user_id' => $request->user()->id]);

        return back()->with('success', 'Note added.');
    }
}
