<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Category;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryAmenityController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.categories-amenities.index', [
            'tab' => $request->string('tab')->value() === 'amenities' ? 'amenities' : 'categories',
            'categories' => Category::withCount('properties')->orderBy('name')->get(),
            'amenities' => Amenity::withCount('properties')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->where('agency_id', Tenancy::id())]]);
        Category::create(['name' => $data['name'], 'slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Category added.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Category removed.');
    }

    public function storeAmenity(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique('amenities', 'name')->where('agency_id', Tenancy::id())]]);
        Amenity::create(['name' => $data['name'], 'slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Amenity added.');
    }

    public function destroyAmenity(Amenity $amenity): RedirectResponse
    {
        $amenity->delete();

        return back()->with('success', 'Amenity removed.');
    }
}
