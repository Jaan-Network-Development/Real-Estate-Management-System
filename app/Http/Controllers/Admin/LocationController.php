<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('admin.locations.index', [
            'locations' => Location::withCount('properties')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.locations.create', ['location' => new Location]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique('locations', 'name')->where('agency_id', Tenancy::id())]]);
        Location::create(['name' => $data['name'], 'slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.locations.index')->with('success', 'Location added.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', ['location' => $location]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique('locations', 'name')->where('agency_id', Tenancy::id())->ignore($location->id)]]);
        $location->update(['name' => $data['name'], 'slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.locations.index')->with('success', 'Location updated.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('admin.locations.index')->with('success', 'Location deleted.');
    }
}
