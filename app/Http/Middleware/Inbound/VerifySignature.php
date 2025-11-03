<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $required = (bool) config('inbound.require_signature', false);
        $secret   = (string) config('inbound.webhook_secret', '');

        if (!$required) {
            return $next($request);
        }

        if ($secret === '') {
            return response()->json(['error' => 'signature_invalid'], 401);
        }

        $sig = (string) $request->header('X-Signature', '');
        if (stripos($sig, 'sha256=') !== 0) {
            return response()->json(['error' => 'signature_invalid'], 401);
        }
        $provided = substr($sig, 7); // بعد "sha256="

        $raw = (string) $request->attributes->get('raw_body', $request->getContent());
        $calc = base64_encode(hash_hmac('sha256', $raw, $secret, true));

        if (!hash_equals($calc, $provided)) {
            return response()->json(['error' => 'signature_invalid'], 401);
        }

        return $next($request);
    }
}
