<?php

namespace App\Http\Middleware;

use App\Support\Audit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role = 'admin'): Response
    {
        if ($request->user()?->role !== $role) {
            Audit::log('authorization.denied', context: ['role' => $role, 'path' => $request->path()]);

            abort(403);
        }

        return $next($request);
    }
}
