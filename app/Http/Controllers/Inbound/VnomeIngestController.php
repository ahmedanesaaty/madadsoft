<?php

namespace App\Http\Controllers\Inbound;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessInboundMessage;

class VnomeIngestController extends Controller
{
    public function ingest(Request $request): JsonResponse
    {
        $json   = (array) $request->attributes->get('json', []);
        $raw    = (string) $request->attributes->get('raw_body', $request->getContent());
        $hdrs   = [
            'provider'   => (string) $request->header('X-Provider', ''),
            'timestamp'  => (string) $request->header('X-Request-Timestamp', ''),
            'sig'        => (string) $request->header('X-Signature', ''),
            'idem_key'   => (string) $request->header('Idempotency-Key', data_get($json, 'message.id', '')),
            'content_type' => (string) $request->header('Content-Type', ''),
        ];

        // ادفع المعالجة للخلفية (سريعًا)
        ProcessInboundMessage::dispatch([
            'headers'      => $hdrs,
            'payload'      => $json,
            'raw'          => $raw,
            'received_at'  => now()->toIso8601String(),
        ]);

        // لوج خفيف للتتبّع
        Log::channel('inbound')->info('inbound.accepted', [
            'event_id'   => data_get($json, 'event_id'),
            'message_id' => data_get($json, 'message.id'),
            'idem_key'   => $hdrs['idem_key'],
        ]);

        Log::channel('inbound')->info('inbound.received_full', [
            'headers' => $hdrs,
            'payload' => $json,
            'raw_len' => strlen($raw),
        ]);

        // رد فوري ≤ 1s
        return response()->json(['accepted' => true], 200);
    }
}
