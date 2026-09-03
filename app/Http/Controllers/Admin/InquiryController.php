<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'all';

        $query = Inquiry::with('property');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => [
                'all' => Inquiry::count(),
                'new' => Inquiry::where('status', 'new')->count(),
                'unattended' => Inquiry::where('status', 'unattended')->count(),
                'attended' => Inquiry::where('status', 'attended')->count(),
            ],
        ]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:new,attended,unattended']]);
        $inquiry->update($data);

        return back()->with('success', 'Inquiry updated.');
    }
}
