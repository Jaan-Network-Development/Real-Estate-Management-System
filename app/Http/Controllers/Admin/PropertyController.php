<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Amenity;
use App\Models\Category;
use App\Models\Location;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Property::query()->with(['location', 'agent', 'images']);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%");
            });
        }

        if ($type = $request->string('type')->value()) {
            $query->where('type', $type);
        }

        if ($locationId = $request->integer('location_id')) {
            $query->where('location_id', $locationId);
        }

        if ($agentId = $request->integer('agent_id')) {
            $query->where('agent_id', $agentId);
        }

        $request->validate(['min_price' => ['nullable', 'numeric'], 'max_price' => ['nullable', 'numeric']]);

        if ($minPrice = $request->input('min_price')) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice = $request->input('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        $view = $request->string('view')->value() === 'table' ? 'table' : 'grid';

        // Counted before the status filter so every chip shows what it would lead to.
        $statusCounts = (clone $query)->toBase()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $sort = $request->string('sort')->value();

        match ($sort) {
            'price_high' => $query->orderByDesc('price'),
            'price_low' => $query->orderBy('price'),
            default => $query->latest('listed_date'),
        };

        $properties = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.properties.index', [
            'properties' => $properties,
            'view' => $view,
            'sort' => $sort,
            'statusCounts' => $statusCounts,
            'locations' => Location::orderBy('name')->get(),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
            'filters' => $request->only(['q', 'type', 'status', 'location_id', 'agent_id', 'min_price', 'max_price']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.properties.create', [
            'property' => new Property,
            'locations' => Location::orderBy('name')->get(),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'amenities' => Amenity::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $property = DB::transaction(function () use ($request): ?Property {
            if ($request->user()->agency->remainingQuota('properties') === 0) {
                return null;
            }

            return Property::create([
                ...$request->safe()->except(['categories', 'amenities']),
                'reference_code' => $this->nextReferenceCode(),
                'sold_at' => in_array($request->input('status'), Property::CLOSED, true) ? now() : null,
            ]);
        });

        if (! $property) {
            return back()->withInput()->with('error', 'Your plan\'s property limit has been reached.');
        }

        $property->categories()->sync($request->input('categories', []));
        $property->amenities()->sync($request->input('amenities', []));

        return redirect()->route('admin.properties.show', $property)->with('success', 'Property created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property): View
    {
        $property->load(['location', 'agent', 'categories', 'amenities', 'bookings.customer', 'statusHistory.user']);

        return view('admin.properties.show', ['property' => $property]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property): View
    {
        $property->load(['categories', 'amenities']);

        return view('admin.properties.edit', [
            'property' => $property,
            'locations' => Location::orderBy('name')->get(),
            'agents' => User::inCurrentAgency()->where('role', 'agent')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'amenities' => Amenity::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $property->update([
            ...$request->safe()->except(['categories', 'amenities']),
            'sold_at' => in_array($request->input('status'), Property::CLOSED, true) ? ($property->sold_at ?? now()) : null,
        ]);

        $property->categories()->sync($request->input('categories', []));
        $property->amenities()->sync($request->input('amenities', []));

        return redirect()->route('admin.properties.show', $property)->with('success', 'Property updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property): RedirectResponse
    {
        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted.');
    }

    private function nextReferenceCode(): string
    {
        $last = Property::query()
            ->selectRaw('MAX(CAST(SUBSTRING(reference_code, 5) AS UNSIGNED)) as max_number')
            ->value('max_number');

        return 'REF-'.(($last ?? 1853) + 1);
    }
}
