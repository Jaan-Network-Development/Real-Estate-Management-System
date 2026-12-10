<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\FacebookPostResource;
use App\Models\FacebookAccount;
use App\Models\FacebookPost;
use App\Models\Property;
use App\Support\Tenancy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacebookPostController extends Controller
{
    public function index(): JsonResponse
    {
        $account = FacebookAccount::current();

        return response()->json(['data' => [
            'account' => ['page_name' => $account->page_name, 'connected' => $account->connected],
            'posts' => FacebookPostResource::collection(FacebookPost::with('property')->latest()->take(30)->get()),
        ]]);
    }

    /**
     * Auto-generated post text for a property: details, price and the agent's contact.
     */
    public function draft(Property $property): JsonResponse
    {
        $property->load(['location', 'agent']);

        $lines = array_filter([
            "{$property->title} ({$property->reference_code})",
            ($property->listing_type === 'rent' ? 'For rent' : 'For sale').' - '.ucfirst($property->type).($property->location ? ", {$property->location->name}" : ''),
            $property->metaLabel() ?? $property->sizeLabel(),
            'Price: '.$property->fullPrice(),
            $property->description ? Str::limit(strip_tags($property->description), 300) : null,
            $property->agent ? "Contact: {$property->agent->name}".($property->agent->phone ? " - {$property->agent->phone}" : '') : null,
        ]);

        return response()->json(['data' => [
            'caption' => implode("\n", $lines),
            'hashtags' => array_values(array_filter([
                'RealEstate',
                'SriLanka',
                ucfirst($property->type),
                $property->location ? preg_replace('/\W+/', '', $property->location->name) : null,
            ])),
        ]]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => ['nullable', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'caption' => ['required', 'string', 'max:2000'],
            'hashtags' => ['nullable', 'string', 'max:500'],
            'action' => ['required', 'in:publish,schedule'],
            'scheduled_at' => ['nullable', 'date', 'required_if:action,schedule'],
        ]);

        $isPublish = $validated['action'] === 'publish';

        $post = FacebookPost::create([
            'property_id' => $validated['property_id'] ?? null,
            'caption' => $validated['caption'],
            'hashtags' => $validated['hashtags'] ?? null,
            'status' => $isPublish ? 'published' : 'scheduled',
            'scheduled_at' => $isPublish ? null : $validated['scheduled_at'],
            'published_at' => $isPublish ? now() : null,
        ]);

        return (new FacebookPostResource($post->load('property')))->response()->setStatusCode(201);
    }
}
