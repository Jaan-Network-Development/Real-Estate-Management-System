<?php

namespace App\Http\Middleware;

use App\Support\Audit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applied to every web request so that no signed-in route can skip these checks.
 */
class EnforceAccountSecurity
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $startedAt = $request->session()->get('auth.started_at');

        if ($startedAt === null) {
            $request->session()->put('auth.started_at', $startedAt = now()->getTimestamp());
        }

        if (! $user->is_active || $user->agency?->isSuspended()) {
            return $this->signOut($request, 'This account is not active. Contact your administrator.');
        }

        if (now()->getTimestamp() - $startedAt > config('security.absolute_session_minutes') * 60) {
            return $this->signOut($request, 'Your session has expired. Please sign in again.');
        }

        if ($request->routeIs('logout')) {
            return $next($request);
        }

        if ($user->hasMfaEnabled()) {
            if ($request->session()->get('auth.mfa_user_id') !== $user->id && ! $request->routeIs('mfa.challenge', 'mfa.verify')) {
                return redirect()->route('mfa.challenge');
            }
        } elseif ($user->requiresMfa() && ! $request->routeIs('mfa.setup', 'mfa.enable')) {
            return redirect()->route('mfa.setup');
        }

        return $next($request);
    }

    private function signOut(Request $request, string $message): Response
    {
        Audit::log('auth.session_terminated', context: ['reason' => $message]);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
