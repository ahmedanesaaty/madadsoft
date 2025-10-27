<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTimestampSkew
{
    public function handle(Request $request, Closure $next): Response
    {
        $hdr = $request->header('X-Request-Timestamp'); // millis
        if (!is_numeric($hdr)) {
            return response()->json(['error' => 'timestamp_skew'], 401);
        }

        $accept = (int) config('inbound.accept_skew_ms', 300000);
        $nowMs  = (int) round(microtime(true) * 1000);
        $delta  = abs($nowMs - (int)$hdr);

        if ($delta > $accept) {
            return response()->json(['error' => 'timestamp_skew'], 401);
        }

        return $next($request);
    }
}
