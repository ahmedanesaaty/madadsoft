<?php

namespace App\Jobs;

use App\Models\Provider;
use App\Models\Whatsapp\WhatsTransfer;
use App\Services\Whatsapp\TemplateResponder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsProvider;
use App\Services\Whatsapp\MessageAnalysis\PillarsValidator;
use App\Services\Whatsapp\MessageAnalysis\FinalTransfer;
use App\Services\Whatsapp\MessageAnalysis\BuildContext;
use App\Services\Whatsapp\MessageAnalysis\Queries;
use App\Services\Whatsapp\MessageAnalysis\TransferParserHelpers;
use App\Services\Whatsapp\MessageAnalysis\TransferParserStrict;
use App\Services\Whatsapp\MessageAnalysis\TransferResult;
use App\Services\Whatsapp\ReplySender;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class ProcessInboundMessage implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;
 public $uniqueFor = 120;
    public function __construct(public array $envelope)
    {
        //
    }

    public function uniqueId(): string
    {
        $p    = $this->envelope['payload'] ?? [];
        $prov = (string) data_get($p, 'source.provider', '');
        $eid  = (string) data_get($p, 'event_id', '');
        $mid  = (string) data_get($p, 'message.id', '');
        $sess = (string) data_get($p, 'source.account_id', '');

        return $prov . '|' . $sess . '|' . ($eid !== '' ? $eid : $mid);
    }

    public function handle(): void
    {
        $payload = $this->envelope['payload'] ?? [];
        $msgType    = data_get($payload, 'message.type');
        $chatType    = data_get($payload, 'message.chat.type');
        $msgText = data_get($payload, 'message.text');
        $chatId  = data_get($payload, 'message.chat.id');
        $msgId   = data_get($payload, 'message.id');
        $session = data_get($payload, 'source.account_id'); // مثال e_6__wa_5
        $groupJid  = (string) data_get($payload, 'message.chat.id');   // مثال: 1203...@g.us أو ...@c.us
        $senderFromJid   = (string) data_get($payload, 'message.from');  
        $senderAuthorJid = (string) data_get($payload, 'message.author');  
        $isGroup =   $chatType == "group" ? true : false;  // مثال: 9677...@c.us
                
                
        Log::channel('inbound')->info('inbound.processing', [
            'event_id'   => $payload['event_id'] ?? null,
            'message_id' => $msgId,
            'type'       => $msgType,
            'chat'       => $chatId,
            "session"    => $session,
            "msg_text"    => $msgText,
            'chatType' => $chatType,
            'isGroup' => $isGroup
        ]);

        // 1) رفض غير النصّي
        if ($msgType !== 'text') {
            Log::channel('inbound')->info('inbound.skipped_non_text', [
                'message_id' => $msgId,
                'type'       => $msgType,
            ]);
            return;
        }


        // 2) تحقق الحقول الأساسية
        if (!$session || !$chatId || !$msgId) {
            Log::channel('inbound')->error('inbound.reply_fail', [
                'reason'   => 'missing_fields',
                'session'  => $session,
                'chat_id'  => $chatId,
                'quoted_id'=> $msgId,
            ]);
            return;
        }

        // 3) استخرج entityNum و waNum من session_name (نفس شاشة الربط)
        if (!preg_match('/^e_(\d+)__wa_(\d+)$/', (string) $session, $m)) {
            Log::channel('inbound')->error('inbound.reply_fail', [
                'reason'  => 'bad_session_name_format',
                'session' => $session,
            ]);
            return;
        }
        $entityNum = (int) $m[1];
        $waNum     = (int) $m[2];

$result     = Queries::findMembershipAndEmployeeId($entityNum, $groupJid, $senderFromJid);
$allowed    = $result['allowed'];          // يعتمد فقط على وجود السجل
$employeeId = $result['employee_id'];      // قد تكون null وهذا طبيعي

if (!$allowed) {
    Log::channel('inbound')->info('inbound.skipped_not_allowed_member', [
        'message_id' => $msgId,
        'chat'       => $groupJid,
        'member'     => $senderFromJid,
        'entity'     => $entityNum,
    ]);
    return;
}

        $provider = new WhatsProvider(); 

   
        $base =  Provider::where('is_active', 1)->value('domain');
      
        if ($base === '') {
            Log::channel('inbound')->error('inbound.reply_fail', [
                'reason' => 'missing_base_url',
                'note'   => '',
            ]);
            return;
        }
        if (!preg_match('~^https?://~i', $base)) {
            $base = 'http://' . $base;
        }
        $url = rtrim($base, '/') . '/api/reply';

        try {
            $bearerToken = $provider->token($waNum, $entityNum, $session);
        } catch (\Throwable $e) {
            Log::channel('inbound')->error('inbound.reply_fail', [
                'reason' => 'jwt_token_error',
                'error'  => $e->getMessage(),
            ]);
            return;
        }

        // لوج تشخيصي آمن (بدون أسرار)
        Log::channel('inbound')->info('inbound.reply_setup', [
            'url'       => $url,
            'auth_mode' => $provider->authMode ?? 'bearer',
            'jwt_algo'  => $provider->algo    ?? 'HS256',
        ]);

        // بعد بناء $url و $bearerToken مباشرة
$send = function (string $text) use ($url, $session, $chatId, $msgId, $provider, $bearerToken, $entityNum, $waNum): bool {
    $result = ReplySender::sendReply(
        url:          $url,
        session:      $session,
        chatId:       $chatId,
        quotedId:     $msgId,
        text:         $text,
        authMode:     $provider->authMode ?? 'bearer',
        bearerToken:  $bearerToken,
        sharedSecret: $provider->secret ?? null,
        timeout:      (int) ($provider->timeout ?: 20),
        meta:         ['e' => $entityNum, 'wa' => $waNum],
    );
    return (bool) $result['ok'];
};

        // 6) حمولة الرد
        $replyText = '....';
        
        if(TemplateResponder::isHawalaHelpTrigger($msgText)){
            $replyText = TemplateResponder::buildHawalaGuide();
            $send($replyText);
            return;
           
        }

        else if(TemplateResponder::isSenderTemplateTrigger($msgText)){
            $replyText = TemplateResponder::buildSenderOnlyTemplate();
            $send($replyText);
            return;
        }

        else if(TemplateResponder::isRecipientTemplateTrigger ($msgText)){
            $replyText = TemplateResponder::buildRecipientOnlyTemplate();
            $send($replyText);
            return;
        }



            

            $parsed = TransferParserStrict::parseTransferMessageStrict($msgText, );


                
            $amountPresent  = ($parsed->data->amount !== null);
            $namePresentRaw = (isset($parsed->data->rec_name)  && trim((string) $parsed->data->rec_name)  !== '');
            $phonePresentRaw= (isset($parsed->data->rec_mobile)&& trim((string) $parsed->data->rec_mobile) !== '');

            $pillarCount = ($amountPresent ? 1 : 0)
                        + ($namePresentRaw ? 1 : 0)
                        + ($phonePresentRaw ? 1 : 0);


            $hasSender =
            ( isset($parsed->data->sender_name) && trim((string) $parsed->data->sender_name) !== '')
            ||
            (isset($parsed->data->sender_mobile) && trim((string) $parsed->data->sender_mobile) !== '');

            // 0 ركن → تجاهل بصمت
            if ($pillarCount === 0) {
                return;
            }

            // 1 ركن فقط → تجاهل بصمت
            if ($pillarCount === 1) {
                return;
            }

            if ($pillarCount === 2) {
                $replyText = TemplateResponder::buildHowToTemplate($hasSender);
                $send($replyText);
                return;  
            }

            

            $check = PillarsValidator::validatePillars([
                'amount'     => $parsed->data->amount ?? null,
                'rec_name'   => $parsed->data->rec_name ?? null,
                'rec_mobile' => $parsed->data->rec_mobile ?? null,
                'sender_name'   => $parsed->data->sender_name ?? null,   // ✅ جديد
                'sender_mobile' => $parsed->data->sender_mobile ?? null, // ✅ جديد
            ]);
            // if(!$check->ok){
            //     $replyText = TemplateResponder::buildHowToTemplate($hasSender);
            //     $send($replyText);
            //     return;
            // }

        // Log::channel('inbound')->info('transfaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.data', [
        //     'amount'         => $parsed->data->amount,
        //     'currency'       => $parsed->data->currency,
        //     'sender_name'    => $parsed->data->sender_name,
        //     'rec_name'       => $parsed->data->rec_name,
        //     'rec_mobile'     => $parsed->data->rec_mobile,
        //     'sender_mobile'  => $parsed->data->sender_mobile,
        //     'note'           => $parsed->data->note,
        //     "commission_deducted" => $parsed->data->commission_deducted
        // ]);

            if (!$check->ok) {
                // استخدم الرسالة الجاهزة إن وُجدت، وإلا اجمع الأخطاء كسطور منقّطة
                $replyText = $check->message !== ''
                    ? $check->message
                    : (count($check->errors) ? "• " . implode("\n• ", array_map('trim', $check->errors)) : 'حدث خطأ غير متوقع، حاول مرة أخرى.');

                $send("❌ " . $replyText);
                return;
            }
            else if ($check->ok) {
            // لو خزّنت الخام في $parsed->data->amount_raw
            $src =  $parsed->data->amount ?? null;

            if ($src !== null) {
                $norm = TransferParserHelpers::parseAmount((string)$src);
                if ($norm !== null) {
                    $parsed->data->amount = (float) $norm;   // الآن صارت 76576 بدل 76,576
                }
            }
        }



/** @var array $n  // يحتوي مفاتيح: isGroup, from, author, senderName, chatName, text, chatId */
/** @var \App\Services\Whatsapp\MessageAnalysis\ParserResponse $parsed */
/** @var array $payload  // قد يحتوي rawMsgId | id لاستخدامه كـ quoted_id */
/** @var int $entityId   // ✅ تمرير entity_id مباشرة بدلاً من meta.sessionName */

// 1) بناء الـ Context
$ctx = new BuildContext();
$ctx->isGroup   = (bool) ($isGroup ?? false);
$ctx->from      = (string) ($senderFromJid ?? '');
$ctx->author    = $senderAuthorJid   ?? null;
$ctx->pushname  = $senderFromJid;
$ctx->chatName  = $chatId;
$ctx->text      = $msgText;
$ctx->chatId    = $chatId;
$ctx->entity_id = $entityNum; // ✅ بديل meta.sessionName

// 2) بناء الحمولة
$result  =  FinalTransfer::makeTransferPayload($parsed, $ctx);
$finalPayload = $result->data;   // ← الآن صحيح استخدام ->data
$message = $result->message;


if($finalPayload == null){
    $replyText = $message;
         $send($replyText);
         return;
}

else{
     Log::channel('inbound')->info('transfarrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr.data', [
        'from_contact'   => $finalPayload->from_contact,
        'whats_account'  => $finalPayload->whats_account,
        'amount'         => $finalPayload->amount,
        'currency'       => $finalPayload->currency,
        'sender_name'    => $finalPayload->sender_name,
        'rec_name'       => $finalPayload->rec_name,
        'rec_mobile'     => $finalPayload->rec_mobile,
        'sender_mobile'  => $finalPayload->sender_mobile,
        'target'         => $finalPayload->target,
        'alt_target'     => $finalPayload->alt_target,
        'note'           => $finalPayload->note,
        'org_msg'        => $finalPayload->org_msg,
        'transfer_type'  => $finalPayload->transfer_type,
        'message_type'   => $finalPayload->message_type,
        'status'         => $finalPayload->status,
        'commission_deducted' => $finalPayload->commission_deducted,
        'commission_amount' => $finalPayload->commission_amount
    ]);




try {
    $record = WhatsTransfer::create([
        'from_contact'   => $finalPayload->from_contact,
        'whats_account'  => $finalPayload->whats_account,
        'amount'         => $finalPayload->amount,
        'currency'       => $finalPayload->currency,
        'sender_name'    => $finalPayload->sender_name,
        'rec_name'       => $finalPayload->rec_name,
        'rec_mobile'     => $finalPayload->rec_mobile,
        'sender_mobile'  => $finalPayload->sender_mobile,
        'target'         => $finalPayload->target,
        'alt_target'     => $finalPayload->alt_target,
        'note'           => $finalPayload->note,
        'org_msg'        => $finalPayload->org_msg,
        'transfer_type'  => $finalPayload->transfer_type,
        'message_type'   => $finalPayload->message_type,
        'status'         => $finalPayload->status,
        'entity_id'      => $entityNum,
        'employee_id'    => $employeeId,
        'commission_deducted' => $finalPayload->commission_deducted,
        'commission_amount' => $finalPayload->commission_amount

    ]);

    $saved = $record->exists && $record->wasRecentlyCreated;

    if ($saved) {
        $send($result->message);
    return;
    } else {
      return;
    }
    

} catch (\Throwable $e) {
    // ⚠️ حصل استثناء أثناء الحفظ (خطأ قواعد بيانات، mass assignment، إلخ)
    Log::error('Failed to store whats_transfer: '.$e->getMessage(), ['payload' => $finalPayload]);
    // return response()->json(['ok' => false, 'error' => 'store_failed'], 500);
}


}

        

// … تابع المعالجة هنا عندما يكون الركنان أو أكثر متوفرَين

        
        // $body = [
        //     'session_name' => $session,
        //     'chat_id'      => $chatId,
        //     'quoted_id'    => $msgId,
        //     'text'         => $replyText,
        // ];

        // // 7) منطق B: بناء Http client هنا بنفس أسلوب WhatsProvider::http() وإرسال JSON
        // try {
        //     $http = Http::withOptions(['timeout' => $provider->timeout ?: 20])->acceptJson();

        //     if (($provider->authMode ?? 'bearer') === 'bearer') {
        //         $http = $http->withToken($bearerToken, 'Bearer');
        //     } elseif (($provider->authMode ?? '') === 'header' && ($provider->secret ?? '') !== '') {
        //         $http = $http->withHeaders([
        //             'X-Shared-Secret' => $provider->secret,
        //             'x-shared-secret' => $provider->secret,
        //         ]);
        //     }

        //     // إرسال JSON صريح
        //     $resp = $http->asJson()->post($url, $body);

        //     $ok  = $resp->json('ok');
        //     $mid = $resp->json('message_id');

        //     if ($resp->successful() && $ok === true) {
        //         Log::channel('inbound')->info('inbound.reply_ok', [
        //             'message_id' => $msgId,
        //             'reply_mid'  => $mid,
        //             'to'         => $chatId,
        //             'session'    => $session,
        //             'mode'       => $provider->authMode ?? 'bearer',
        //         ]);
        //         if (PHP_SAPI === 'cli') {
        //             $out = new \Symfony\Component\Console\Output\ConsoleOutput();
        //             $out->writeln("\x1b[32mReply sent OK\x1b[0m to {$chatId} (session={$session}), reply_mid={$mid}");
        //         }
        //     } else {
        //         Log::channel('inbound')->error('inbound.reply_fail', [
        //             'status'  => $resp->status(),
        //             'body'    => $resp->body(),
        //             'sent'    => $body,
        //             'url'     => $url,
        //             'mode'    => $provider->authMode ?? 'bearer',
        //             "e"       => $entityNum,
        //             "wa"      => $waNum
        //         ]);
        //         if (PHP_SAPI === 'cli') {
        //             $out = new \Symfony\Component\Console\Output\ConsoleOutput();
        //             $out->writeln("\x1b[31mReply failed\x1b[0m status={$resp->status()} body=" . $resp->body());
        //         }
        //     }
        // } catch (\Throwable $e) {
        //     Log::channel('inbound')->error('inbound.reply_error', [
        //         'error' => $e->getMessage(),
        //         'url'   => $url,
        //         'sent'  => $body,
        //     ]);
        //     if (PHP_SAPI === 'cli') {
        //         $out = new \Symfony\Component\Console\Output\ConsoleOutput();
        //         $out->writeln("\x1b[31mReply exception:\x1b[0m " . $e->getMessage());
        //     }
        // }
    }
}
