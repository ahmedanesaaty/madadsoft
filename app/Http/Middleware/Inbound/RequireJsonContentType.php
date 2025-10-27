<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireJsonContentType
{
    public function handle(Request $request, Closure $next): Response
    {
        $ct = (string) $request->header('Content-Type', '');
        if (stripos($ct, 'application/json') === false) {
            return response()->json(['error' => 'invalid_json'], 415);
        }
        return $next($request);
    }
}
