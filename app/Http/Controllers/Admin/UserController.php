<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::inCurrentAgency()->withCount('properties')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = DB::transaction(function () use ($request, $data): ?User {
            $agency = $request->user()->agency;

            if ($agency->remainingQuota('users') === 0) {
                return null;
            }

            $user = new User($data);
            $user->forceFill(['agency_id' => $agency->id, 'email_verified_at' => now()])->save();

            return $user;
        });

        if (! $user) {
            return back()->withInput($request->except('password'))->with('error', 'Your plan\'s user limit has been reached.');
        }

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user->id);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admins cannot lock themselves out or drop their own admin role.
        if ($user->is($request->user())) {
            unset($data['role'], $data['is_active']);
        }

        $user->update($data);

        if (! $user->is($request->user()) && ($user->wasChanged(['password', 'role']) || ! $user->is_active)) {
            $user->terminateSessions();
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->id === auth()->id(), 403, "You can't delete your own account.");

        $user->terminateSessions();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function resetMfa(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'Ask another administrator to reset your own authenticator.');

        $user->resetMfa();
        $user->terminateSessions();
        Audit::log('auth.mfa_reset', $user);

        return back()->with('success', 'Multi-factor authentication was reset.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password' => [$ignoreId ? 'nullable' : 'required', 'string', Password::defaults()],
            'role' => ['required', 'in:admin,agent'],
            'phone' => ['nullable', 'string', 'max:255'],
            'employee_code' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_code')->where('agency_id', Tenancy::id())->ignore($ignoreId)],
            'designation' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'hex_color'],
            'is_active' => ['boolean'],
        ]);
    }
}
