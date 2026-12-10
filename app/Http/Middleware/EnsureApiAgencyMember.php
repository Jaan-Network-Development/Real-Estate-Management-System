<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiAgencyMember
{
    /**
     * API clients must belong to an active agency. An expired subscription leaves data readable but frozen.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $agency = $user?->agency;

        if (! $user || ! $user->is_active || $user->isSuperAdmin() || $agency === null || $agency->isSuspended()) {
            $user?->currentAccessToken()?->delete();

            return response()->json(['message' => 'This account is not active. Contact your administrator.'], 403);
        }

        if (! $request->isMethodSafe() && ! $agency->hasActiveSubscription()) {
            return response()->json(['message' => 'Your subscription has expired. The account is read-only until it is renewed.'], 403);
        }

        return $next($request);
    }
}
