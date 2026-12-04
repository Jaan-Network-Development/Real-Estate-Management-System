<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\Plan;
use App\Models\Scopes\AgencyScope;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Super admins manage agencies and subscriptions. They see counts, never agency business data.
 */
class AgencyController extends Controller
{
    public function index(): View
    {
        return view('platform.agencies.index', [
            'agencies' => Agency::with('plan')
                ->withCount(['users', 'properties' => fn ($query) => $query->withoutGlobalScope(AgencyScope::class)])
                ->orderBy('name')
                ->paginate(30),
        ]);
    }

    public function create(): View
    {
        return view('platform.agencies.create', ['agency' => new Agency, 'plans' => Plan::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            ...$this->rules(),
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        ]);

        $admin = DB::transaction(function () use ($data): User {
            $agency = Agency::create($data);

            // The random password is never shown; the admin chooses one through the emailed link.
            $admin = new User(['name' => $data['admin_name'], 'email' => $data['admin_email'], 'password' => Str::password(40), 'role' => 'admin']);
            $admin->forceFill(['agency_id' => $agency->id, 'email_verified_at' => now()])->save();

            return $admin;
        });

        Password::sendResetLink(['email' => $admin->email]);

        return redirect()->route('platform.agencies.index')->with('success', 'Agency created. A password setup link was emailed to its admin.');
    }

    public function edit(Agency $agency): View
    {
        return view('platform.agencies.edit', [
            'agency' => $agency,
            'plans' => Plan::orderBy('id')->get(),
            'admins' => $agency->users()->where('role', 'admin')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Agency $agency): RedirectResponse
    {
        $agency->update($request->validate($this->rules()));

        if ($agency->isSuspended()) {
            $agency->users->each->terminateSessions();
        }

        return redirect()->route('platform.agencies.index')->with('success', 'Agency updated.');
    }

    public function resetMfa(Agency $agency, int $member): RedirectResponse
    {
        $admin = $agency->users()->where('role', 'admin')->findOrFail($member);
        $admin->resetMfa();
        $admin->terminateSessions();
        Audit::log('auth.mfa_reset', $admin);

        return back()->with('success', 'Multi-factor authentication was reset.');
    }

    public function audit(): View
    {
        return view('platform.audit', ['entries' => AuditLog::with('user')->latest('id')->paginate(50)]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'plan_id' => ['required', 'exists:plans,id'],
            'status' => ['required', 'in:active,suspended'],
            'subscription_ends_at' => ['nullable', 'date'],
        ];
    }
}
