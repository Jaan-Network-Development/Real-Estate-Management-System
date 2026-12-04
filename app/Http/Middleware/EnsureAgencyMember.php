<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgencyMember
{
    /**
     * Agency screens require an agency. An expired subscription leaves the data readable but frozen.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('platform.agencies.index');
        }

        abort_if($user->agency === null, 403);

        if (! $request->isMethodSafe() && ! $user->agency->hasActiveSubscription()) {
            return back()->with('error', 'Your subscription has expired. The account is read-only until it is renewed.');
        }

        return $next($request);
    }
}
