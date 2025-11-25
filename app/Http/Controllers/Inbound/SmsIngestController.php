<?php

namespace App\Http\Controllers\Inbound;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;

use App\Jobs\ProcessInboundSms;
use App\Services\Whatsapp\TemplateResponder;

class SmsIngestController extends Controller
{
    public function store(Request $request): JsonResponse
{
    // 1) تحقق الحقول المستلمة من Flutter
    $data = $request->validate([
        'message'       => ['required', 'string'],
        'timestamp'     => ['nullable', 'regex:/^\d{10}(\d{3})?$/'], // 10 ثانية | 13 ملي ثانية
        'sender_mobile' => ['required', 'string', 'max:32', 'regex:/^\+?[1-9]\d{6,14}$/'],
    ]);

    // 2) استخراج المستخدم ثم entity_id
    $user      = $request->user();
    $entity_id = $user->entity_id ?? ($user->entity->id ?? null);

    if (!$entity_id) {
        return response()->json([
            'status'  => 'error',
            'message' => 'لا يوجد entity_id مرتبط بالمستخدم.',
        ], 422);
    }

    $msgText       = (string) $data['message'];
    $sender_mobile = (string) $data['sender_mobile'];
    $ts            = (string) ($data['timestamp'] ?? '');

    // 2.1) فحص القوالب (Preflight) — يُرجع 200 مع نصّ القالب بدل 202
    try {
        if (TemplateResponder::isHawalaHelpTrigger($msgText)) {
            $replyText = TemplateResponder::buildHawalaGuide();
            Log::channel('sms-inbound')->info('sms.template_reply', [
                'entity_id'     => $entity_id,
                'sender_mobile' => $sender_mobile,
                'template'      => 'hawala_help',
            ]);
            return response()->json([
                'status'  => 'accepted',
                'message' => $replyText,
            ], 200);
        } elseif (TemplateResponder::isSenderTemplateTrigger($msgText)) {
            $replyText = TemplateResponder::buildSenderOnlyTemplate();
            Log::channel('sms-inbound')->info('sms.template_reply', [
                'entity_id'     => $entity_id,
                'sender_mobile' => $sender_mobile,
                'template'      => 'sender_only',
            ]);
            return response()->json([
                'status'  => 'accepted',
                'message' => $replyText,
            ], 200);
        } elseif (TemplateResponder::isRecipientTemplateTrigger($msgText)) {
            $replyText = TemplateResponder::buildRecipientOnlyTemplate();
            Log::channel('sms-inbound')->info('sms.template_reply', [
                'entity_id'     => $entity_id,
                'sender_mobile' => $sender_mobile,
                'template'      => 'recipient_only',
            ]);
            return response()->json([
                'status'  => 'accepted',
                'message' => $replyText,
            ], 200);
        }
    } catch (\Throwable $e) {
        Log::channel('sms-inbound')->error('sms.template_reply.error', [
            'entity_id' => $entity_id,
            'error'     => $e->getMessage(),
        ]);
        // في حال فشل غير متوقع، نكمل لمسار الطابور كـ graceful fallback
    }

    // 3) تحويل الطابع الزمني إن وُجد
    $sentAt = $ts
        ? (strlen($ts) === 13
            ? Carbon::createFromTimestampMs((int)$ts)
            : Carbon::createFromTimestamp((int)$ts))
        : null;

    // 4) لوج خفيف
    Log::channel('sms-inbound')->info('sms.inbound.accepted', [
        'entity_id'     => $entity_id,
        'sender_mobile' => $sender_mobile,
        'raw_len'       => strlen($msgText),
    ]);

    $envelope = [
        'entity_id'     => $entity_id,
        'message'       => $msgText,
        'sender_mobile' => $sender_mobile,
        'timestamp'     => $ts !== '' ? $ts : null,
        'sent_at'       => $sentAt?->toIso8601String(),
        'meta'          => [
            'ip' => $request->ip(),
            'ua' => (string) $request->header('User-Agent', ''),
        ],
    ];

    ProcessInboundSms::dispatch($envelope)
        ->onQueue(config('queue.queues.sms', 'sms'));

    return response()->json([
        'status' => 'accepted',
    ], 202);
}

}
