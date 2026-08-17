<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * GET /health and GET /ready per prompt.md §28. Both report only
 * up/down per dependency — never connection strings, hostnames, or
 * stack traces, since this endpoint is typically unauthenticated so a
 * load balancer/orchestrator can poll it.
 */
class HealthController extends Controller
{
    /**
     * Liveness: is the process able to serve a request at all.
     */
    public function health(): JsonResponse
    {
        return response()->json(['status' => 'ok']);
    }

    /**
     * Readiness: are this instance's critical dependencies reachable.
     */
    public function ready(): JsonResponse
    {
        $checks = [
            'database' => $this->check(fn () => DB::connection()->getPdo() !== null),
            'cache' => $this->check(function () {
                $key = 'health:ready:'.now()->timestamp;
                Cache::put($key, true, 5);

                return Cache::pull($key) === true;
            }),
        ];

        $ready = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $ready ? 'ok' : 'degraded',
            'checks' => $checks,
        ], $ready ? 200 : 503);
    }

    private function check(\Closure $probe): bool
    {
        try {
            return (bool) $probe();
        } catch (\Throwable) {
            return false;
        }
    }
}
