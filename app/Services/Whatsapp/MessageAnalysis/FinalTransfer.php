<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

use App\Models\Whatsapp\WhatsTransferError;
use App\Services\Whatsapp\ErrorsMessage;
use Illuminate\Support\Facades\Log;

final class TransferResult
{
    public function __construct(
        public ?TransferPayload $data,
        public string $message
    ) {}
}



final class FinalTransfer
{
    public static function plainDb(string $s): string
{
    // شيل المسافات/التبويب ببداية كل سطر (الـ nowdoc يحافظ عليها)
    $s = preg_replace('/^[ \t]+/m', '', $s) ?? $s;

    // شيل تنسيقات واتساب الشائعة: *bold* _italic_ ~strike~ ```code``` `code`
    $s = preg_replace('/\*(.*?)\*/u', '$1', $s) ?? $s;
    $s = preg_replace('/_(.*?)_/u', '$1', $s) ?? $s;
    $s = preg_replace('/~(.*?)~/u', '$1', $s) ?? $s;
    $s = preg_replace('/```(.*?)```/us', '$1', $s) ?? $s;
    $s = preg_replace('/`(.*?)`/us', '$1', $s) ?? $s;

    // نظّف الفراغات الفائضة وأسطر فاضية متتالية
    $s = preg_replace('/\n{3,}/', "\n\n", $s) ?? $s;

    return trim($s);
}

    /**
     * مكافئ makeTransferPayload(parsed, ctx) بدون meta (تم الاستبدال بـ ctx->entity_id)
     */
    public static function makeTransferPayload(ParserResponse $parsed, BuildContext $ctx): TransferResult
    {
        // رقم المرسل
        $senderJid   = $ctx->isGroup ? ($ctx->author ?? $ctx->from) : $ctx->from;
        $jidNumber   = self::msisdnFromJid($senderJid);
        $whatsAccount = $parsed->data->whats_account ?? $jidNumber ?? null;


        if ($ctx->isGroup && $ctx->chatId) {
            $dbMsisdn = Queries::getGroupAccountMsisdnForSender((int) $ctx->entity_id, $ctx->chatId);
         
            // نطبّع إلى صيغة محليّة صحيحة إن أمكن
            $normalized = $dbMsisdn ? Phones::normalizeYemenPhone($dbMsisdn) : null;

            if ($normalized) {
                $whatsAccount = $normalized;
            } elseif ($dbMsisdn && trim($dbMsisdn) !== '') {
                $whatsAccount = trim($dbMsisdn);
            }

        }

        /* ── العملة: aliases أولاً → fallback + تطابق كامل → بحث جزئي ── */
        $currency = null;

        $rawInputCurrency = null;
        if ($parsed->data->currency !== null && trim((string)$parsed->data->currency) !== '') {
            $rawInputCurrency = trim((string)$parsed->data->currency);
        }

        try {
            $entityIdForAlias = $ctx->entity_id;

            if ($rawInputCurrency) {
                // 1) أولاً: ابحث في expression_aliases (يرجع اسم من جدول currencies) ضمن نفس الـ entity
                $dbAlias = null;
                if ($entityIdForAlias !== null) {
                    $dbAlias = Queries::resolveCurrencyAliasForGroup($entityIdForAlias, $rawInputCurrency);
                }

                if ($dbAlias) {
                    $currency = $dbAlias; // ✅ اعتماد نتيجة aliases
                } else {
                    // 2) فشل aliases → طبّع المدخل ثم طابق الاسم الناتج تطابقًا كاملاً داخل currencies لنفس الـentity
                    $guessed = CurrencyAlias::fallbackCurrencyAlias($rawInputCurrency);

                    if ($guessed !== null && $entityIdForAlias !== null) {
                        $matchedExact = Queries::matchCurrencyNameForEntity($entityIdForAlias, $guessed->value);
                        if ($matchedExact) {
                            $currency = $matchedExact;
                        }
                    }

                    // 3) لو لم ننجح: ابحث جزئيًا باستخدام النص الخام للمستخدم (بدون تطبيع)
                    if (!$currency && $entityIdForAlias !== null) {
                        $matchedPartial = Queries::findCurrencyByPartialNameForEntity($entityIdForAlias, $rawInputCurrency);
                        if ($matchedPartial) {
                            $currency = $matchedPartial; // مثال: "ريال" ← "ريال يمني"
                            Log::info('[wa-hub][currency] partial match', [
                                'input' => $rawInputCurrency,
                                'matched' => $currency,
                                'entity_id' => $entityIdForAlias,
                            ]);
                        }
                    }

                    if (!$currency) {
                        Log::warning('[wa-hub][currency] no alias/match', [
                            'input' => $rawInputCurrency,
                            'entity_id' => $entityIdForAlias,
                        ]);
                    }
                }
            } else {
                // لا يوجد حقل "العملة" في الرسالة → منطق السابق
                if ($ctx->isGroup && $ctx->chatId) {
                    $currency = Queries::getGroupCurrencyByJid($ctx->chatId);
                    Log::info('[wa-hub][currency] group no-input → wa_groups.currency', [
                        'group' => $ctx->chatId,
                        'currency' => $currency,
                    ]);
                } else {
                    Log::info('[wa-hub][currency] direct/private no-input → currency=null');
                    $currency = null;
                }
            }
        } catch (\Throwable $e) {
            Log::error('[wa-hub][currency] resolution error: '.$e->getMessage(), [
                'input' => $rawInputCurrency,
                'entity_id' => $ctx->entity_id,
            ]);
            $currency = null;
        }

        if($currency === null || trim((string) $currency) === '' )
        {
            WhatsTransferError::create([
                'entity_id' => $ctx->entity_id,
                'original_message' => $ctx->text,
                'reject_reason' => self::plainDb(ErrorsMessage::$CurrencyError),
                'message_source' => 1,
            ]);
            return  new TransferResult(
                data: null,
                message: ErrorsMessage::$CurrencyError
            );
                    
        }

        // الحقول الإضافية
        $note   = $parsed->data->note ?? null;

        // transfer_type: من DB للمجموعات
        $transferType = null; // 1 | 2 | null
        if ($transferType !== 1 && $transferType !== 2 && $ctx->isGroup && $ctx->chatId) {
            $dbType = Queries::getGroupTransferTypeForSender((int) $ctx->entity_id, $ctx->chatId);
            if ($dbType === 1 || $dbType === 2) {
                $transferType = $dbType;
            }
        }

        // الآن: ابقَ على displayFromContact كـ fallback ثم احسم من القاعدة
        $displayFromContact = self::preferredFromContact($ctx, $whatsAccount ?? null);

        $fromContactValue = $displayFromContact;
        if ($ctx->isGroup && $ctx->chatId) {
            $acc = Queries::getGroupAccountNameForSender((int) $ctx->entity_id, $ctx->chatId);
            if ($acc && trim($acc) !== '') {
                $fromContactValue = trim($acc);
            }
        }
        if ($ctx->isGroup && $ctx->chatId) {
            if ($transferType === 1) {
                // قبض → account_name
                $acc = Queries::getGroupAccountNameForSender((int) $ctx->entity_id, $ctx->chatId);
                if ($acc && trim($acc) !== '') {
                    $fromContactValue = trim($acc);
                }
            } elseif ($transferType === 2) {
                // توريد → entity_name
                $ent = Queries::getGroupEntityNameForSender((int) $ctx->entity_id, $ctx->chatId);
                if ($ent && trim($ent) !== '') {
                    $fromContactValue = trim($ent);
                }
            }
        }

        // 1) قيم من رسالة الحوالة إن وجدت:
        $msgSenderName = null;
        if ($parsed->data->sender_name !== null && trim((string)$parsed->data->sender_name) !== '') {
            $msgSenderName = trim((string)$parsed->data->sender_name);
        }

        $msgSenderMobile = null;
        if ($parsed->data->sender_mobile !== null && trim((string)$parsed->data->sender_mobile) !== '') {
            $msgSenderMobile = trim((string)$parsed->data->sender_mobile);
        }

        // 2) Fallbacks المطلوبة:
        $senderNameFinal = $msgSenderName ?: ($fromContactValue ?: null);
        $senderMobileFinal = $msgSenderMobile ?: ($whatsAccount ?: null);

        // بناء الحمولة
        $payload = new TransferPayload();
        $payload->from_contact  = $fromContactValue;
        $payload->whats_account = $whatsAccount;

        // في TS كان parseAmount يرجع عددًا صحيحًا؛ نحافظ عليه كعدد صحيح إن أمكن
        $payload->amount   = ($parsed->data->amount !== null) ? (float)$parsed->data->amount : null;
        
        $payload->currency = $currency; // قد تكون null — سيتم التعامل معها في طبقة أخرى

        $payload->sender_name   = $senderNameFinal;
        $payload->rec_name      = $parsed->data->rec_name ?? null;
        $payload->rec_mobile    = $parsed->data->rec_mobile ?? null;
        $payload->sender_mobile = $senderMobileFinal;
        $payload->note          = $note;

        $payload->org_msg   = $ctx->text ?: null;
        $payload->warnings  = $parsed->warnings ?? [];
        $payload->confidence= $parsed->confidence ?? 1.0;

        // إن لم يُحدَّد بشكل صحيح، القيمة الافتراضية 1 (قبض)
        $payload->transfer_type = ($transferType === 1 || $transferType === 2) ? $transferType : 1;
        $payload->message_type  = 1;
        $payload->status        = 0;

        $mapping = Queries::resolveTargetsForTransfer(
             $ctx->entity_id,
            (string) $ctx->chatId,
            $payload->currency ?? null,
            (float) $payload->amount,
            $payload->transfer_type
         );

     
         // 5) ✅ تعبئة target/alt_target بأمان (inline بدلاً من دالة applyTargetsDefault)
        $payload->target  = isset($mapping['target']) ? trim((string) $mapping['target']) : '';
        $payload->alt_target = isset($mapping['alt_target']) ? trim((string) $mapping['alt_target']) : '';


        if(
        $payload->target === null || trim((string) $payload->target) === '' ||
        $payload->alt_target === null || trim((string) $payload->alt_target) === ''
        )  {
            WhatsTransferError::create([
                'entity_id' => $ctx->entity_id,
                'original_message' => $ctx->text,
                'reject_reason' => self::plainDb(ErrorsMessage::$TargetError),
                'message_source' => 1,
            ]);

            return  new TransferResult(
                data: null,
                message: ErrorsMessage::$TargetError
            );
        }

        Log::channel('inbound')->info('transfaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.data', [
            'amount'         => $parsed->data->amount,
            'currency'       => $parsed->data->currency,
            'sender_name'    => $parsed->data->sender_name,
            'rec_name'       => $parsed->data->rec_name,
            'rec_mobile'     => $parsed->data->rec_mobile,
            'sender_mobile'  => $parsed->data->sender_mobile,
            'note'           => $parsed->data->note,
            "commission_deducted" => $parsed->data->commission_deducted
        ]);
        // نوع العمولة من الرسالة (0=صافي، 1=منها)
        $payload->commission_deducted = $parsed->data->commission_deducted ?? 1;

        // نفّذ استعلام العمولة فقط إذا كانت "منها" (1)
        if($payload->commission_deducted === 0){
            $payload->commission_amount = 0.0;
        }
        else if (
            $payload->commission_deducted === 1
            && $payload->currency !== null
            && $payload->amount !== null
            && $payload->amount > 0
            && $ctx->entity_id
            && $ctx->chatId
        ) {
            $commissionAmount = Queries::resolveCommissionForTransfer(
                (int) $ctx->entity_id,
                (string) $ctx->chatId,
                (string) $payload->currency,
                (float) $payload->amount
            );

            // خزّن قيمة العمولة إن وُجدت
            $payload->commission_amount = is_numeric($commissionAmount) ? (float) $commissionAmount : null;

            // إن كانت العمولة موجودة: اطرحها من المبلغ وحدّث amount
            if ($payload->commission_amount !== null ) {

                if ((float) $payload->amount > (float) $payload->commission_amount){
                     $newAmount = (float) $payload->amount - (float) $payload->commission_amount;
                    $payload->amount = $newAmount;
                }              
                 else {
                    
                    // أضف تحذيرًا تشخيصيًا (اختياري)
                    $payload->warnings[] = 'E_COMMISSION_EXCEEDS_AMOUNT';
                }

                // (اختياري) تقريب خانتين:
                // $newAmount = round($newAmount, 2);

              
            }
        } 

        // ====== Fallback المرحلة الثانية (currency_id = 0) ======
if (
    $payload->commission_deducted === 1
    && ($payload->commission_amount === null) // لم نجد عمولة مباشرة
    && $payload->currency !== null
    && $payload->amount !== null
    && $payload->amount > 0
    && $ctx->entity_id
    && $ctx->chatId
    && trim((string)$payload->currency) === 'ريال يمني' // شرط عدم الخصم لغير العملية اليمنية
) {
    $fb = Queries::resolveCommissionForTransferGlobal(
        (int) $ctx->entity_id,
        (string) $ctx->chatId,
        (string) $payload->currency,
        (float) $payload->amount
    );

        //     Log::channel('inbound')->info('transfaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.data', [
        //     'amount'         => $fb,
            
        // ]);
    if (is_array($fb) && isset($fb['commission_amount_input'])) {
        $payload->commission_amount = (float) $fb['commission_amount_input'];

        if ((float)$payload->commission_amount >= 0) {
            if ((float)$payload->amount > (float)$payload->commission_amount) {
                $payload->amount = (float)$payload->amount - (float)$payload->commission_amount;
            } else {
                $payload->warnings[] = 'E_COMMISSION_EXCEEDS_AMOUNT';
            }
        }
    }
}

// ====== المرحلة 3: قواعد عمومية للمجموعات (group_jid='0') + عملة محددة ======
if (
    $payload->commission_deducted === 1
    && $payload->commission_amount === null
    && $payload->currency !== null
    && $payload->amount !== null
    && $payload->amount > 0
    && $ctx->entity_id
    && $ctx->chatId
) {
    $commissionAmount3 = Queries::resolveCommissionForTransferGroupZero(
        (int) $ctx->entity_id,
        (string) $ctx->chatId,
        (string) $payload->currency,
        (float) $payload->amount,
         $payload->transfer_type
    );


    if (is_numeric($commissionAmount3)) {
        $payload->commission_amount = (float) $commissionAmount3;

        if ((float)$payload->amount > (float)$payload->commission_amount) {
            $payload->amount = (float)$payload->amount - (float)$payload->commission_amount;
        } else {
            $payload->warnings[] = 'E_COMMISSION_EXCEEDS_AMOUNT';
        }
    }
}

// ====== المرحلة 4: قواعد عمومية للمجموعات (group_jid='0') + لكلّ العملات (currency_id=0) ======
if (
    $payload->commission_deducted === 1
    && $payload->commission_amount === null
    && $payload->currency !== null
    && $payload->amount !== null
    && $payload->amount > 0
    && $ctx->entity_id
    && $ctx->chatId
    && trim((string)$payload->currency) === 'ريال يمني' // شرط عدم الخصم لغير العملية اليمنية

) {
    $fb4 = Queries::resolveCommissionForTransferGlobalGroupZero(
        (int) $ctx->entity_id,
        (string) $ctx->chatId,
        (string) $payload->currency,
        (float) $payload->amount,
         $payload->transfer_type
    );

    if (is_array($fb4) && isset($fb4['commission_amount_input'])) {
        $payload->commission_amount = (float) $fb4['commission_amount_input'];

        if ((float)$payload->amount > (float)$payload->commission_amount) {
            $payload->amount = (float)$payload->amount - (float)$payload->commission_amount;
        } else {
            $payload->warnings[] = 'E_COMMISSION_EXCEEDS_AMOUNT';
        }
    }
}




    if($payload->commission_amount === null || trim((string) $payload->commission_amount) === '' ){

        // شرط مؤقت لاجل العملات اغير يمنية
        if (trim((string)$payload->currency) !== 'ريال يمني'){
            $payload->commission_amount = 0;
            $payload->commission_deducted = 0;
              return  new TransferResult(
                    data: $payload,
                    message: "*عزيزي العميل، تم استقبال طلبك بنجاح، جاري التحقق من الرصيد وتنفيذ العملية تلقائيًا 🔄*"
                );
        }

         WhatsTransferError::create([
            'entity_id' => $ctx->entity_id,
            'original_message' => $ctx->text,
            'reject_reason' => self::plainDb(ErrorsMessage::$CommissionAmountError),
            'message_source' => 1,
         ]);
        return  new TransferResult(
                data: null,
                message: ErrorsMessage::$CommissionAmountError
            );
        }

    return  new TransferResult(
                    data: $payload,
                    message: "*عزيزي العميل، تم استقبال طلبك بنجاح، جاري التحقق من الرصيد وتنفيذ العملية تلقائيًا 🔄*"
                );
        
    }

    /* ================= Helpers ================= */

    /** دالة مساعدة: استخراج رقم محلي مُطبّع من JID */
    private static function msisdnFromJid(?string $jid): ?string
    {
        if ($jid === null || $jid === '') return null;
        $raw = explode('@', $jid)[0] ?? '';
        $norm = Phones::normalizeYemenPhone($raw);
        return $norm ?: null;
    }

    /** دالة مساعدة: اسم "لطيف" للعرض فقط */
    private static function preferredFromContact(BuildContext $ctx, ?string $fallbackNumber): string
    {
        $name = trim((string) (($ctx->pushname ?? '') !== '' ? $ctx->pushname : ($ctx->chatName ?? '')));
        if ($name !== '' && mb_strlen($name, 'UTF-8') >= 2) {
            return $name;
        }
        return $fallbackNumber ?? '-';
    }
}
