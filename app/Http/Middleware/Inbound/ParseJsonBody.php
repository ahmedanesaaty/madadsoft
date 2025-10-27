<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParseJsonBody
{
    public function handle(Request $request, Closure $next): Response
    {
        $raw = (string) $request->attributes->get('raw_body', $request->getContent());
        $json = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($json)) {
            return response()->json(['error' => 'invalid_json'], 400);
        }

        $request->attributes->set('json', $json);
        return $next($request);
    }
}
