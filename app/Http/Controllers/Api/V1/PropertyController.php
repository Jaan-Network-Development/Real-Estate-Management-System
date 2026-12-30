<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyResource;
use App\Models\Amenity;
use App\Models\Category;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropertyController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:house,land,apartment,commercial,condominium,villa'],
            'status' => ['nullable', 'in:'.implode(',', array_keys(\App\Models\Property::STATUSES))],
            'listing_type' => ['nullable', 'in:sale,rent'],
            'location_id' => ['nullable', 'integer'],
            'min_price' => ['nullable', 'numeric'],
            'max_price' => ['nullable', 'numeric'],
            'sort' => ['nullable', 'in:newest,price_high,price_low'],
        ]);

        $query = Property::query()->with(['location', 'agent', 'images']);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('reference_code', 'like', "%{$search}%"));
        }

        foreach (['type', 'status', 'listing_type', 'location_id'] as $column) {
            if ($request->filled($column)) {
                $query->where($column, $request->input($column));
            }
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        match ($request->input('sort')) {
            'price_high' => $query->orderByDesc('price'),
            'price_low' => $query->orderBy('price'),
            default => $query->latest('listed_date'),
        };

        return PropertyResource::collection($query->orderByDesc('id')->paginate(20)->withQueryString());
    }

    public function show(Property $property): PropertyResource
    {
        return new PropertyResource($property->load(['location', 'agent', 'images', 'categories', 'amenities']));
    }

    public function photo(Property $property, PropertyImage $image): StreamedResponse
    {
        abort_unless($image->path && Storage::disk('local')->exists($image->path), 404);

        return Storage::disk('local')->response($image->path, 'photo.jpg', [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    /**
     * Reference data for filters and booking forms.
     */
    public function lookups(): JsonResponse
    {
        return response()->json(['data' => [
            'locations' => Location::orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'amenities' => Amenity::orderBy('name')->get(['id', 'name']),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(['id', 'name']),
        ]]);
    }
}
