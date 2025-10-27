<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaxBodySize
{
    public function handle(Request $request, Closure $next): Response
    {
        $max = (int) config('inbound.max_body_bytes', 2_097_152);

        // نحاول أخد Content-Length أو نقرأ البودي لحساب الحجم
        $raw = $request->getContent();
        $len = (int) ($request->header('Content-Length', strlen($raw)));

        if ($len > $max) {
            return response()->json(['error' => 'payload_too_large'], 413);
        }

        // مرر النص الخام للأمام لتجنّب قراءته مرة أخرى
        $request->attributes->set('raw_body', $raw);

        return $next($request);
    }
}
