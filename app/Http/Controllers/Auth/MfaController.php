<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use App\Support\Totp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MfaController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasMfaEnabled()) {
            return redirect()->route('profile.edit');
        }

        // Kept in the session until a code proves the authenticator holds it.
        $secret = $request->session()->get('mfa.pending_secret') ?? Totp::generateSecret();
        $request->session()->put('mfa.pending_secret', $secret);

        return view('auth.mfa-setup', [
            'secret' => $secret,
            'uri' => Totp::uri($secret, $user->email, config('app.name')),
        ]);
    }

    public function enable(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        $user = $request->user();
        $secret = $request->session()->get('mfa.pending_secret');
        $step = $secret && ! $user->hasMfaEnabled() ? Totp::verify($secret, $request->string('code')->value()) : null;

        if ($step === null) {
            throw ValidationException::withMessages(['code' => 'That code is not valid.']);
        }

        $codes = collect(range(1, 8))->map(fn () => Str::lower(Str::random(12)));

        $user->forceFill([
            'mfa_secret' => $secret,
            'mfa_recovery_codes' => $codes->map(fn (string $code) => Hash::make($code))->all(),
            'mfa_confirmed_at' => now(),
            'mfa_last_used_step' => $step,
        ])->save();

        $request->session()->forget('mfa.pending_secret');
        $this->markPassed($request, $user);
        Audit::log('auth.mfa_enabled');

        return redirect()->route('mfa.recovery-codes')->with('recovery_codes', $codes->all());
    }

    public function recoveryCodes(): View|RedirectResponse
    {
        if (! session('recovery_codes')) {
            return redirect()->route('dashboard');
        }

        return view('auth.mfa-recovery-codes', ['codes' => session('recovery_codes')]);
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        if (! $request->user()->hasMfaEnabled()) {
            return redirect()->route('dashboard');
        }

        return view('auth.mfa-challenge');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:20']]);

        $user = $request->user();
        $code = Str::lower(trim($request->string('code')->value()));

        $method = DB::transaction(function () use ($user, $code): ?string {
            $locked = User::query()->lockForUpdate()->findOrFail($user->id);

            if (! $locked->hasMfaEnabled()) {
                return null;
            }

            $step = Totp::verify($locked->mfa_secret, $code, $locked->mfa_last_used_step);

            if ($step !== null) {
                $locked->forceFill(['mfa_last_used_step' => $step])->saveQuietly();

                return 'totp';
            }

            $codes = $locked->mfa_recovery_codes ?? [];

            foreach ($codes as $index => $hash) {
                if (strlen($code) === 12 && Hash::check($code, $hash)) {
                    unset($codes[$index]);
                    $locked->forceFill(['mfa_recovery_codes' => array_values($codes)])->saveQuietly();

                    return 'recovery_code';
                }
            }

            return null;
        });

        if ($method === null) {
            Audit::log('auth.mfa_failed');

            throw ValidationException::withMessages(['code' => 'That code is not valid.']);
        }

        $this->markPassed($request, $user);
        Audit::log('auth.mfa_passed', context: ['method' => $method]);

        return redirect()->intended(route('dashboard'));
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);

        abort_if($request->user()->requiresMfa(), 403, 'Multi-factor authentication is mandatory for your role.');

        $request->user()->resetMfa();
        $request->session()->forget('auth.mfa_user_id');
        Audit::log('auth.mfa_disabled');

        return redirect()->route('profile.edit')->with('status', 'mfa-disabled');
    }

    private function markPassed(Request $request, User $user): void
    {
        $request->session()->regenerate();
        $request->session()->put('auth.mfa_user_id', $user->id);
    }
}
