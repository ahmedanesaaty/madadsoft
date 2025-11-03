<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyGate
{
    public function handle(Request $request, Closure $next): Response
    {
        $json = (array) $request->attributes->get('json', []);
        $key  = (string) $request->header('Idempotency-Key', '');

        if ($key === '') {
            $key = (string) data_get($json, 'message.id', '');
        }

        if ($key === '') {
            return response()->json(['error' => 'missing_idempotency'], 400);
        }

        $ttl  = (int) config('inbound.idempotency_ttl_sec', 86400);
        $raw  = (string) $request->attributes->get('raw_body', $request->getContent());
        $fp   = base64_encode(hash('sha256', $raw, true));

        // add() تُرجِع false إذا المفتاح موجود أصلًا → نعتبره تكرار
        $stored = Cache::add("inbound:idem:{$key}", $fp, $ttl);

        if (!$stored) {
            // تكرار: أرجع 200 فوري ولا تُعِد المعالجة
            return response()
                ->json(['accepted' => true], 200)
                ->withHeaders(['X-Idempotent-Replay' => '1']);
        }

        // مرّر الطلب للتنفيذ (سيعود 200 من الكنترولر)
        return $next($request);
    }
}
