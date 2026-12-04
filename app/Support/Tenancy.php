<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Resolves which agency the current execution is allowed to touch.
 */
class Tenancy
{
    private static ?int $override = null;

    /**
     * Web requests are restricted to the signed-in user's agency. Console code is
     * unrestricted unless it opts in through {@see self::run()}.
     */
    public static function isRestricted(): bool
    {
        return self::$override !== null || Auth::check();
    }

    public static function id(): ?int
    {
        return self::$override ?? Auth::user()?->agency_id;
    }

    public static function run(int $agencyId, Closure $callback): mixed
    {
        $previous = self::$override;
        self::$override = $agencyId;

        try {
            return $callback();
        } finally {
            self::$override = $previous;
        }
    }
}
