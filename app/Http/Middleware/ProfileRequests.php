<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProfileRequests
{
    public function handle(Request $request, Closure $next)
    {
        if (! (bool) env('APP_PROFILE', false)) {
            return $next($request);
        }

        $start = microtime(true);
        $response = $next($request);
        $durationMs = (int) round((microtime(true) - $start) * 1000);

        $path = $request->method() . ' ' . $request->path();
        $status = $response->getStatusCode();

        // Log only slow requests
        if ($durationMs >= (int) env('APP_PROFILE_SLOW_MS', 800)) {
            try {
                Log::warning('SLOW_REQUEST', [
                    'ms' => $durationMs,
                    'status' => $status,
                    'path' => $path,
                    'query' => $request->query(),
                    'user' => optional($request->user())->id,
                ]);
            } catch (\Throwable) {}
        }

        return $response;
    }
}


