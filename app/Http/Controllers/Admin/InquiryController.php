<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'all';
        $source = $request->string('source')->value();

        $query = Inquiry::with(['property', 'assignee']);
        if (array_key_exists($source, Inquiry::SOURCES)) {
            $query->where('source', $source);
        }
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'source' => $source,
            'agents' => \App\Models\User::inCurrentAgency()->orderBy('name')->get(['id', 'name']),
            'properties' => Property::orderBy('title')->get(['id', 'title', 'reference_code']),
            'counts' => [
                'all' => Inquiry::count(),
                'new' => Inquiry::where('status', 'new')->count(),
                'unattended' => Inquiry::where('status', 'unattended')->count(),
                'attended' => Inquiry::where('status', 'attended')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'property_id' => ['nullable', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'message' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', Rule::in(array_keys(Inquiry::SOURCES))],
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'follow_up_on' => ['nullable', 'date'],
        ]);

        Inquiry::create([...$data, 'source' => $data['source'] ?? 'other', 'status' => 'new']);

        return back()->with('success', 'Inquiry added.');
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', 'required', 'in:new,attended,unattended'],
            'follow_up_on' => ['sometimes', 'nullable', 'date'],
            'assigned_to' => ['sometimes', 'nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
        ]);
        $inquiry->update($data);

        return back()->with('success', 'Inquiry updated.');
    }
}
