<?php

use App\Http\Middleware\EnforceAccountSecurity;
use App\Http\Middleware\EnsureAgencyMember;
use App\Http\Middleware\EnsureApiAgencyMember;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        // Signs out other sessions when a password changes.
        $middleware->authenticateSessions();

        $middleware->web(append: [EnforceAccountSecurity::class]);

        $middleware->alias([
            'role' => EnsureUserIsAdmin::class,
            'agency' => EnsureAgencyMember::class,
            'api.agency' => EnsureApiAgencyMember::class,
            'permission' => EnsurePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
