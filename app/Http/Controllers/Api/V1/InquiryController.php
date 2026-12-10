<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\InquiryResource;
use App\Models\Inquiry;
use App\Support\Tenancy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:new,attended,unattended']]);

        $query = Inquiry::with('property');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return InquiryResource::collection($query->latest()->paginate(20)->withQueryString());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'property_id' => ['nullable', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry = Inquiry::create([...$data, 'status' => 'new']);

        return (new InquiryResource($inquiry->load('property')))->response()->setStatusCode(201);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): InquiryResource
    {
        $inquiry->update($request->validate(['status' => ['required', 'in:new,attended,unattended']]));

        return new InquiryResource($inquiry->load('property'));
    }
}
