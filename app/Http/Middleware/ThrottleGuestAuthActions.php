<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fortify only throttles login/two-factor/passkeys/verification out of
 * the box (prompt.md §25 wants every sensitive endpoint limited). Rather
 * than mutating already-registered Route instances after the fact —
 * fragile, since it depends on provider boot order relative to Fortify's
 * own route registration — this sits in the `fortify.middleware` group
 * that wraps every Fortify route, and only enforces a limiter for the
 * route names that need one.
 */
class ThrottleGuestAuthActions
{
    /**
     * @var array<string, string>
     */
    private const ROUTE_LIMITERS = [
        'register.store' => 'register',
        'password.email' => 'password-reset',
        'password.update' => 'password-reset',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()?->getName();
        $limiterName = self::ROUTE_LIMITERS[$routeName] ?? null;

        if ($limiterName === null) {
            return $next($request);
        }

        $limiter = RateLimiter::limiter($limiterName);
        $limit = $limiter ? $limiter($request) : null;

        if (! $limit) {
            return $next($request);
        }

        $key = $limit->key ?: $routeName;

        if (RateLimiter::tooManyAttempts($key, $limit->maxAttempts)) {
            abort(429, 'Too many attempts. Please try again later.');
        }

        RateLimiter::hit($key, $limit->decaySeconds);

        return $next($request);
    }
}
