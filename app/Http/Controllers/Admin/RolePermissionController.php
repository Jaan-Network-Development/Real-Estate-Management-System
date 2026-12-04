<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(): View
    {
        $stored = RolePermission::query()->where('role', 'agent')->pluck('allowed', 'permission_key');

        return view('admin.roles.index', [
            'permissions' => collect(Permissions::AGENT_DEFAULTS)
                ->map(fn (bool $default, string $key) => (bool) ($stored[$key] ?? $default)),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['allowed' => ['nullable', 'array']]);
        $allowed = $data['allowed']['agent'] ?? [];

        foreach (array_keys(Permissions::AGENT_DEFAULTS) as $key) {
            RolePermission::query()->updateOrCreate(
                ['role' => 'agent', 'permission_key' => $key],
                ['allowed' => isset($allowed[$key])]
            );
        }

        return back()->with('success', 'Permissions updated.');
    }
}
