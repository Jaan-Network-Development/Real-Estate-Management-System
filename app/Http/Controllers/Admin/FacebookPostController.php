<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacebookAccount;
use App\Models\FacebookPost;
use App\Models\Property;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacebookPostController extends Controller
{
    public function index(): View
    {
        return view('admin.facebook.index', [
            'account' => FacebookAccount::current(),
            'posts' => FacebookPost::with('property')->latest()->take(20)->get(),
            'properties' => Property::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'property_id' => ['nullable', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'caption' => ['required', 'string', 'max:2000'],
            'hashtags' => ['nullable', 'string', 'max:500'],
            'action' => ['required', 'in:publish,schedule'],
            'scheduled_at' => ['nullable', 'date', 'required_if:action,schedule'],
        ]);

        $isPublish = $validated['action'] === 'publish';

        FacebookPost::create([
            'property_id' => $validated['property_id'] ?? null,
            'caption' => $validated['caption'],
            'hashtags' => $validated['hashtags'] ?? null,
            'status' => $isPublish ? 'published' : 'scheduled',
            'scheduled_at' => $isPublish ? null : $validated['scheduled_at'],
            'published_at' => $isPublish ? now() : null,
            'reach' => $isPublish ? random_int(200, 1500) : null,
        ]);

        return redirect()->route('admin.facebook.index')->with('success', $isPublish ? 'Post published.' : 'Post scheduled.');
    }

    public function publish(FacebookPost $facebookPost): RedirectResponse
    {
        $facebookPost->update([
            'status' => 'published',
            'published_at' => now(),
            'reach' => $facebookPost->reach ?? random_int(200, 1500),
        ]);

        return back()->with('success', 'Post published.');
    }

    public function destroy(FacebookPost $facebookPost): RedirectResponse
    {
        $facebookPost->delete();

        return back()->with('success', 'Post removed.');
    }

    public function toggleAccount(): RedirectResponse
    {
        $account = FacebookAccount::current();
        $account->update(['connected' => ! $account->connected]);

        return back()->with('success', $account->connected ? 'Facebook account connected.' : 'Facebook account disconnected.');
    }
}
