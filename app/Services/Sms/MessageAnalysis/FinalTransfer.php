<?php

declare(strict_types=1);

namespace App\Services\Sms\MessageAnalysis;

use App\Models\Whatsapp\WhatsTransferError;
use App\Services\SharedMessageAnalysis\CurrencyAlias;
use App\Services\SharedMessageAnalysis\ParserResponse;
use App\Services\SharedMessageAnalysis\Phones;
use App\Services\SharedMessageAnalysis\Queries as SharedQueries;
use App\Services\SharedMessageAnalysis\TransferPayload;
use App\Services\Whatsapp\ErrorsMessage;
use App\Services\Whatsapp\MessageAnalysis\FinalTransfer as MessageAnalysisFinalTransfer;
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

        public static function makeTransferPayload(ParserResponse $parsed,BuildContext $ctx): TransferResult {
             $normalized = $ctx->sender_mobile ? Phones::normalizeYemenPhone($ctx->sender_mobile) : null;
            
             if ($normalized) {
                $whatsAccount = $normalized;
            } elseif ($ctx->sender_mobile && trim($ctx->sender_mobile) !== '') {
                $whatsAccount = trim($ctx->sender_mobile);
            }

            $accountId= Queries::getAccountIDForSender((int) $ctx->entity_id, $ctx->sender_mobile);

            $accountName = null;
            if ($accountId !== null) {
                $accountName = SharedQueries::getAccountNameById((int) $ctx->entity_id, (int) $accountId);
            }

            if ($accountId === null || trim((string) $accountId) === '') {
                  WhatsTransferError::create([
                    'entity_id'        => $ctx->entity_id,
                    'original_message' => $ctx->msgText,
                    'reject_reason'    => self::plainDb("تعذر تحديد حساب المرسل من الرقم. $accountId"), // أو نص من ErrorsMessage
                    'message_source'   => 2,
                ]);
                return new TransferResult(
                    data: null,
                    message: '' // ضع هنا رسالة مناسبة تُرسل للعميل لو حاب
                );
            }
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
                    $dbAlias = SharedQueries::resolveCurrencyAlias($entityIdForAlias, $rawInputCurrency);
                }

                if ($dbAlias) {
                    $currency = $dbAlias; // ✅ اعتماد نتيجة aliases
                } else {
                    // 2) فشل aliases → طبّع المدخل ثم طابق الاسم الناتج تطابقًا كاملاً داخل currencies لنفس الـentity
                    $guessed = CurrencyAlias::fallbackCurrencyAlias($rawInputCurrency);

                    
                    if ($guessed !== null && $entityIdForAlias !== null) {
                        $matchedExact = SharedQueries::matchCurrencyNameForEntity($entityIdForAlias, $guessed->value);
                        if ($matchedExact) {
                            $currency = $matchedExact;
                        }
                    }

                    // 3) لو لم ننجح: ابحث جزئيًا باستخدام النص الخام للمستخدم (بدون تطبيع)
                    if (!$currency && $entityIdForAlias !== null) {
                        $matchedPartial = SharedQueries::findCurrencyByPartialNameForEntity($entityIdForAlias, $rawInputCurrency);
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
                if ($ctx->sender_mobile && $ctx->entity_id) {
                    $currency = Queries::getAccountCurrencyByPhoneNumber($ctx->sender_mobile,$ctx->entity_id);
                    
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
                'original_message' => $ctx->msgText,
                'reject_reason' => self::plainDb(ErrorsMessage::$CurrencyError),
                'message_source' => 2,
            ]);
            return  new TransferResult(
                data: null,
                message: ErrorsMessage::$CurrencyError
            );
            
              
        }

        $note   = $parsed->data->note ?? null;

        // transfer_type: من DB للمجموعات
        $transferType = null; // 1 | 2 | null
        if ( $ctx->entity_id && $ctx->sender_mobile) {
            $dbType = Queries::getAccountTransferTypeForSender( $ctx->sender_mobile, (int) $ctx->entity_id,);
            if ($dbType === 1 || $dbType === 2) {
                $transferType = $dbType;
            }
        }


         $fromContactValue = '';


        if ($ctx->entity_id && $ctx->sender_mobile)  {
            //   $fromContactValue = $accountId;
            // if ($transferType === 1) {
            //     // قبض → account_name
            //     $acc = $accountId;
            //     if ($acc && trim($acc) !== '') {
            //         $fromContactValue = trim($acc);
            //     }
            // } elseif ($transferType === 2) {
            //     // توريد → entity_name
            //     $ent = Queries::getAccountTargetNameForSender((int) $ctx->entity_id, $ctx->sender_mobile);
            //     if ($ent && trim($ent) !== '') {
            //         $fromContactValue = trim($ent);
            //     }
            // }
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
        $senderNameFinal = $msgSenderName ?: ($accountName ?: null);
        $senderMobileFinal = $msgSenderMobile ?: ($whatsAccount ?: null);
        
            $payload = new TransferPayload();
            $payload->account_id  = $accountId;
            $payload->from_contact = $accountName;
            $payload->whats_account = $whatsAccount;
            $payload->currency      = $currency; // قد تكون null — سيتم التعامل معها في طبقة أخرى
            $payload->sender_name   = $senderNameFinal;
            $payload->sender_mobile = $senderMobileFinal;
            $payload->rec_name      = $parsed->data->rec_name ?? null;
            $payload->rec_mobile    = $parsed->data->rec_mobile ?? null;
            $payload->amount   =  (float)$parsed->data->amount ;

            $payload->transfer_type = $transferType;
            $payload->org_msg   = $ctx->msgText ?: null;
            $payload->warnings  = $parsed->warnings ?? [];
            $payload->confidence= $parsed->confidence ?? 1.0;
            $payload->message_type  = 2;
            $payload->note          = $note;

                 Log::channel('sms-inbound')->info('transfaaaaaaaaaaaaaaaaaaaaaaaaa.data', [
        'from_contact'   => $payload->account_id,
        'whats_account'  => $payload->whats_account,
        'amount'         => $payload->amount,
        'currency'       => $payload->currency,
        'sender_name'    => $payload->sender_name,
        'rec_name'       => $payload->rec_name,
        'rec_mobile'     => $payload->rec_mobile,
        'sender_mobile'  => $payload->sender_mobile,
        'target'         => $payload->target,
        'alt_target'     => $payload->alt_target,
        'note'           => $payload->note,
        'org_msg'        => $payload->org_msg,
        'transfer_type'  => $payload->transfer_type,
        'message_type'   => $payload->message_type,
        'status'         => $payload->status,
        'commission_deducted' => $payload->commission_deducted,
        'commission_amount' => $payload->commission_amount
    ]);

        $mapping = SharedQueries::resolveTargetsForTransfer(
             $ctx->entity_id,
            (int) $accountId,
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
                'original_message' => $ctx->msgText,
                'reject_reason' => self::plainDb(ErrorsMessage::$TargetError),
                'message_source' => 2,
            ]);

            return  new TransferResult(
                data: null,
                message: ErrorsMessage::$TargetError
            );
            
        }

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
            && $ctx->sender_mobile
        ) {
            $commissionAmount = SharedQueries::resolveCommissionForTransfer(
                (int) $ctx->entity_id,
                (int) $accountId,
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
    && $ctx->sender_mobile
    && trim((string)$payload->currency) === 'ريال يمني' // شرط عدم الخصم لغير العملية اليمنية
) {
    $fb = SharedQueries::resolveCommissionForTransferGlobal(
        (int) $ctx->entity_id,
        (int) $accountId,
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
    && $ctx->sender_mobile
) {
    $commissionAmount3 = SharedQueries::resolveCommissionForTransferGroupZero(
        (int) $ctx->entity_id,
        (int) $accountId,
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
    && $ctx->sender_mobile
    && trim((string)$payload->currency) === 'ريال يمني' // شرط عدم الخصم لغير العملية اليمنية

) {
    $fb4 = SharedQueries::resolveCommissionForTransferGlobalGroupZero(
        (int) $ctx->entity_id,
        (int) $accountId,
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
                    message: "*عزيزي العميل، تم استقبال طلبك بنجاح، ويجري تنفيذ العملية تلقائيًا 🔄*"
                );
            }

        WhatsTransferError::create([
            'entity_id' => $ctx->entity_id,
            'original_message' => $ctx->msgText,
            'reject_reason' => self::plainDb(ErrorsMessage::$CommissionAmountError),
            'message_source' => 2,
         ]);
        return  new TransferResult(
                data: null,
                message: ErrorsMessage::$CommissionAmountError
            );
    //         $record = WhatsTransfer::create([
    //     'from_contact'   => $payload->from_contact,
    //     'whats_account'  => $payload->whats_account,
    //     'amount'         => $payload->amount,
    //     'currency'       => $payload->currency,
    //     'sender_name'    => $payload->sender_name,
    //     'rec_name'       => $payload->rec_name,
    //     'rec_mobile'     => $payload->rec_mobile,
    //     'sender_mobile'  => $payload->sender_mobile,
    //     'target'         => $payload->target,
    //     'alt_target'     => $payload->alt_target,
    //     'note'           => $payload->note,
    //     'org_msg'        => $payload->org_msg,
    //     'transfer_type'  => $payload->transfer_type,
    //     'message_type'   => $payload->message_type,
    //     'status'         => $payload->status,
    //     'entity_id'      => $ctx->entity_id,
    //     'commission_deducted' => $payload->commission_deducted,
    //     'commission_amount' => $payload->commission_amount

    // ]);

    //  $saved = $record->exists && $record->wasRecentlyCreated;

    // if ($saved) {
    //      return response()->json([
    //             'status'     => 'Success',
    //             'result'     => "*عزيزي العميل، تم استقبال طلبك بنجاح، ويجري تنفيذ العملية تلقائيًا 🔄*"
    //         ], 200);
   
    // } else {
    //   return;
    // }
             
        

          
        }

        return  new TransferResult(
            data: $payload,
            message: "*عزيزي العميل، تم استقبال طلبك بنجاح، ويجري تنفيذ العملية تلقائيًا 🔄*"
        );

             

        }
}