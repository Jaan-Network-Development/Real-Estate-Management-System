<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            'Content-Security-Policy' => $this->contentSecurityPolicy(),
        ];

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        if ($request->user()) {
            $headers['Cache-Control'] = 'no-store, private';
        }

        $response->headers->add($headers);

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        // The Vite dev server is only trusted while it is running locally.
        $dev = '';

        if (app()->isLocal() && Vite::isRunningHot()) {
            $url = trim((string) file_get_contents(public_path('hot')));
            $dev = ' '.$url.' '.preg_replace('/^http/', 'ws', $url);
        }

        return implode('; ', [
            "default-src 'self'",
            // 'unsafe-eval' is required by Alpine.js; inline scripts stay blocked.
            "script-src 'self' 'unsafe-eval'".$dev,
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net".$dev,
            "font-src 'self' https://fonts.gstatic.com https://fonts.bunny.net",
            "img-src 'self' data:",
            "connect-src 'self'".$dev,
            "object-src 'none'",
            "base-uri 'none'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ]);
    }
}
