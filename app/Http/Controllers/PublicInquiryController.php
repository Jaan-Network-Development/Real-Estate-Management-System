<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Property;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The inquiry form an agency links to from its website. Reached only through a signed URL.
 */
class PublicInquiryController extends Controller
{
    public function create(Agency $agency): View
    {
        $this->ensureAccepting($agency);

        return view('public.inquiry', ['agency' => $agency]);
    }

    public function store(Request $request, Agency $agency): RedirectResponse
    {
        $this->ensureAccepting($agency);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Hidden from people, so only automated submissions fill it.
        if (! $request->filled('website')) {
            Tenancy::run($agency->id, function () use ($data): void {
                $reference = $data['reference'] ?? null;
                $propertyId = $reference ? Property::where('reference_code', $reference)->value('id') : null;

                Inquiry::create([
                    'name' => $data['name'],
                    'contact' => $data['contact'],
                    'property_id' => $propertyId,
                    'message' => $reference && ! $propertyId ? "[{$reference}] {$data['message']}" : $data['message'],
                    'status' => 'new',
                    'source' => 'website',
                ]);
            });
        }

        return back()->with('success', 'Thank you. We have received your inquiry.');
    }

    private function ensureAccepting(Agency $agency): void
    {
        abort_if($agency->isSuspended() || ! $agency->hasActiveSubscription(), 404);
    }
}
