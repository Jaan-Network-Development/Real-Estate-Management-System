<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'permissionKeys' => RolePermission::query()->distinct()->orderBy('permission_key')->pluck('permission_key'),
            'permissions' => RolePermission::all()->groupBy('role'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $allowed = $request->input('allowed', []);

        foreach (['admin', 'agent'] as $role) {
            foreach ($allowed[$role] ?? [] as $key => $value) {
                RolePermission::query()->updateOrCreate(
                    ['role' => $role, 'permission_key' => $key],
                    ['allowed' => true]
                );
            }

            RolePermission::query()
                ->where('role', $role)
                ->whereNotIn('permission_key', array_keys($allowed[$role] ?? []))
                ->update(['allowed' => false]);
        }

        return back()->with('success', 'Permissions updated.');
    }
}
