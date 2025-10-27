<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

use Illuminate\Support\Facades\Log;

final class FinalTransfer
{
    /**
     * مكافئ makeTransferPayload(parsed, ctx) بدون meta (تم الاستبدال بـ ctx->entity_id)
     */
    public static function makeTransferPayload(ParserResponse $parsed, BuildContext $ctx): TransferPayload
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
                    Log::info('[wa-hub][currency] alias hit', [
                        'input' => $rawInputCurrency,
                        'resolved' => $currency,
                        'entity_id' => $entityIdForAlias,
                    ]);
                } else {
                    // 2) فشل aliases → طبّع المدخل ثم طابق الاسم الناتج تطابقًا كاملاً داخل currencies لنفس الـentity
                    $guessed = CurrencyAlias::fallbackCurrencyAlias($rawInputCurrency);

                    if ($guessed !== null && $entityIdForAlias !== null) {
                        $matchedExact = Queries::matchCurrencyNameForEntity($entityIdForAlias, $guessed->value);
                        if ($matchedExact) {
                            $currency = $matchedExact;
                            Log::info('[wa-hub][currency] fallback exact match', [
                                'input' => $rawInputCurrency,
                                'norm' => CurrencyAlias::_debugNormalizeCurrency($rawInputCurrency),
                                'matched' => $currency,
                                'entity_id' => $entityIdForAlias,
                            ]);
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
        $payload->amount   = ($parsed->data->amount !== null) ? (int)$parsed->data->amount : null;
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
            $payload->amount
         );

     
         // 5) ✅ تعبئة target/alt_target بأمان (inline بدلاً من دالة applyTargetsDefault)
        $t  = isset($mapping['target']) ? trim((string) $mapping['target']) : '';
        $at = isset($mapping['alt_target']) ? trim((string) $mapping['alt_target']) : '';
        $payload->target     = $t  !== '' ? $t  : 'المركز الرئيسي';
        $payload->alt_target = $at !== '' ? $at : 'المركز الرئيسي';

        return $payload;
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
