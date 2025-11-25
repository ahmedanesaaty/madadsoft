<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

// أنابيب التحليل/التحقق/التطبيع
use App\Services\SharedMessageAnalysis\PillarsValidator;
use App\Services\SharedMessageAnalysis\TransferParserHelpers;
use App\Services\SharedMessageAnalysis\TransferParserStrict;

// سياق/بناء الحمولة الخاص بالـ SMS
use App\Services\Sms\MessageAnalysis\BuildContext;
use App\Services\Sms\MessageAnalysis\FinalTransfer;

// الحفظ (يمكنك تغييره لموديل آخر إن رغبت)
use App\Models\Whatsapp\WhatsTransfer;
use App\Services\Whatsapp\TemplateResponder;

class ProcessInboundSms implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 20;
    public $uniqueFor = 120;

    /**
     * @param array $envelope [entity_id, message, sender_mobile, timestamp?, sent_at?, meta?]
     */
    public function __construct(public array $envelope)
    {
        // لا شيء هنا
    }

    /**
     * منع التكرار لنفس الرسالة خلال window محددة
     */
    public function uniqueId(): string
    {
        $e   = $this->envelope;
        $ent = (string) ($e['entity_id'] ?? '');
        $mob = (string) ($e['sender_mobile'] ?? '');
        $ts  = (string) ($e['timestamp'] ?? '');
        $msg = (string) ($e['message'] ?? '');
        $fp  = $ts !== '' ? $ts : substr(hash('sha1', $msg), 0, 16);

        return "sms|{$ent}|{$mob}|{$fp}";
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $e            = $this->envelope;
        $entityId     = (int) ($e['entity_id'] ?? 0);
        $msgText      = (string) ($e['message'] ?? '');
        $senderMobile = (string) ($e['sender_mobile'] ?? '');
        $ts           = (string) ($e['timestamp'] ?? '');
        $sentAt       = null;

        if ($ts !== '') {
            $sentAt = strlen($ts) === 13
                ? Carbon::createFromTimestampMs((int) $ts)
                : Carbon::createFromTimestamp((int) $ts);
        }

        // تحقق أساسي
        if ($entityId <= 0 || $msgText === '' || $senderMobile === '') {
            Log::channel('sms-inbound')->error('sms.processing.invalid_envelope', [
                'entity_id'     => $entityId,
                'sender_mobile' => $senderMobile,
                'has_msg'       => $msgText !== '',
            ]);
            return;
        }

        Log::channel('sms-inbound')->info('sms.processing.start', [
            'entity_id'     => $entityId,
            'sender_mobile' => $senderMobile,
            'has_ts'        => $ts !== '',
        ]);

        // ... بعد التحقق الأساسي مباشرة
        if (
            TemplateResponder::isHawalaHelpTrigger($msgText) ||
            TemplateResponder::isSenderTemplateTrigger($msgText) ||
            TemplateResponder::isRecipientTemplateTrigger($msgText)
        ) {
            Log::channel('sms-inbound')->info('sms.processing.skip_template', [
                'entity_id'     => $entityId,
                'sender_mobile' => $senderMobile,
            ]);
            return; // لا نكمل Parsing/حفظ
        }

        

        // 1) Parse
        $parsed = TransferParserStrict::parseTransferMessageStrict($msgText);

        // 2) حساب الأركان (amount / rec_name / rec_mobile)
        $amountPresent  = ($parsed->data->amount !== null);
        $namePresentRaw = (isset($parsed->data->rec_name)   && trim((string) $parsed->data->rec_name)   !== '');
        $phonePresentRaw= (isset($parsed->data->rec_mobile) && trim((string) $parsed->data->rec_mobile) !== '');

        $pillarCount = ($amountPresent ? 1 : 0)
                     + ($namePresentRaw ? 1 : 0)
                     + ($phonePresentRaw ? 1 : 0);

        // مثل ما كنت عامل في الكنترولر: أقل من 3 → تجاهل
        if ($pillarCount < 3) {
            Log::channel('sms-inbound')->info('sms.processing.skipped_pillars_lt3', [
                'entity_id' => $entityId,
                'pillars'   => $pillarCount,
            ]);
            return;
        }

        // 3) تحقق الأركان
        $check = PillarsValidator::validatePillars([
            'amount'        => $parsed->data->amount ?? null,
            'rec_name'      => $parsed->data->rec_name ?? null,
            'rec_mobile'    => $parsed->data->rec_mobile ?? null,
            'sender_name'   => $parsed->data->sender_name ?? null,
            'sender_mobile' => $parsed->data->sender_mobile ?? null,
        ]);

        if (!$check->ok) {
            Log::channel('sms-inbound')->info('sms.processing.pillars_invalid', [
                'entity_id' => $entityId,
                'errors'    => $check->errors ?? [],
                'message'   => $check->message ?? '',
            ]);
            return;
        }

        // 4) Normalize المبلغ
        $src = $parsed->data->amount ?? null;
        if ($src !== null) {
            $norm = TransferParserHelpers::parseAmount((string) $src);
            if ($norm !== null) {
                $parsed->data->amount = (float) $norm;
            }
        }

        // 5) بناء السياق الخاص بالـSMS
        $ctx = new BuildContext();
        $ctx->entity_id     = $entityId;
        $ctx->sender_mobile = $senderMobile;
        $ctx->msgText       = $msgText;
Log::channel('sms-nbound')->info('transfarr.data', [
    ]);
// 2) بناء الحمولة
$result  =  FinalTransfer::makeTransferPayload($parsed, $ctx);
$finalPayload = $result->data;   // ← الآن صحيح استخدام ->data
$message = $result->message;


if($finalPayload == null){
    $replyText = $message;
    
         return;
}

else{
     Log::channel('sms-inbound')->info('transfarrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr.data', [
        'account_id'   => $finalPayload->account_id,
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
        'account_id'   => $finalPayload->account_id,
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
        'entity_id'      => $entityId,
        'commission_deducted' => $finalPayload->commission_deducted,
        'commission_amount' => $finalPayload->commission_amount

    ]);

    $saved = $record->exists && $record->wasRecentlyCreated;

    if ($saved) {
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
    }
}
