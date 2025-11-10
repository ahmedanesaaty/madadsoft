<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

use Illuminate\Support\Facades\Log;

final class TransferParserStrict extends TransferParserHelpers
{
    /** مكافئ KEY_MAP باستخدام enum (أقرب لفكرة keyof) */
    /** @var array<string, ParsedField> */
    // private const KEY_MAP = [
    //     'المرسل'        => ParsedField::SenderName,
    //     'المستلم'       => ParsedField::RecName,
    //     'هاتف المرسل'   => ParsedField::SenderMobile,
    //     'هاتف المستلم'  => ParsedField::RecMobile,
    //     'المبلغ'        => ParsedField::Amount,
    //     'العملة'        => ParsedField::Currency,
    //     'ملاحظة'        => ParsedField::Note,
    //     'العمولة' | 'العموله'        => ParsedField::CommissionType,
    //     // ملاحظة: لا يوجد مفتاح عربي لـ provider في TS، أبقيناه خارج الخريطة كما هو.
    // ];


    /**
     * مكافئ export function parseTransferMessageStrict(text, ctx?)
     *
     * @param  string         $text
     * @param  ParserCtx|null $ctx
     * @return ParserResponse
     */
    public static function parseTransferMessageStrict(string $text): ParserResponse
    {
        $lines   = TransferParserHelpers::normalizeLines($text);
        $seen    = [];
        $unknown = [];
        $dup     = [];

        /** @var array<string,string> $acc */
        $acc = [];

        $map = TransferParserHelpers::keyMap();

        foreach ($lines as $line) {
    // 1) المحاولة الأساسية: "مفتاح : قيمة" (يشمل ： و ﹕)
    if (preg_match('/^(.+?)\s*(?::|：|﹕)\s*(.*)$/u', $line, $m)) {
        $keyRaw = trim($m[1]);
        $val    = trim($m[2]);

        $key = TransferParserHelpers::normalizeKey($keyRaw);
        if (!array_key_exists($key, $map)) {
            $unknown[] = $keyRaw;
            continue;
        }

        $field = $map[$key];
        if (isset($seen[$field->value])) {
            $dup[] = $keyRaw;
            continue;
        }
        $seen[$field->value] = true;
        $acc[$field->value]  = $val;
        continue;
    }

    // 2) مسار متسامح: "مفتاح قيمة" بدون نقطتين
    $lineNorm = TransferParserHelpers::normalizeKey($line);
    $matched  = false;

    foreach ($lines as $line) {
    // 1) نحاول أولًا النمط التقليدي: "مفتاح : قيمة" (يشمل ： و ﹕)
    if (preg_match('/^(.+?)\s*(?::|：|﹕)\s*(.*)$/u', $line, $m)) {
        $keyRaw = trim($m[1]);
        $val    = trim($m[2]);

        $key = TransferParserHelpers::normalizeKey($keyRaw);
        if (!array_key_exists($key, $map)) {
            $unknown[] = $keyRaw;
            continue;
        }

        $field = $map[$key];
        if (isset($seen[$field->value])) {
            $dup[] = $keyRaw;
            continue;
        }
        $seen[$field->value] = true;
        $acc[$field->value]  = $val;
        continue;
    }

    // 2) مسار متسامح ومتعدّد الأزواج في نفس السطر
    $rest = TransferParserHelpers::normalizeKey($line);
    $alt  = TransferParserHelpers::keysAltPattern();
    $madeProgress = false;

    while ($rest !== '') {
        // يجب أن يبدأ السطر بمفتاح معروف
        if (!preg_match('/^(' . $alt . ')\s*(?::|：|﹕)?\s*(.*)$/u', $rest, $m1)) {
            break; // ليس مفتاحًا في البداية
        }

        $keyNorm = $m1[1];
        $tail    = $m1[2];

        // القيمة: كل شيء حتى المفتاح التالي أو نهاية السلسلة
        if (preg_match('/^(.*?)(?=\s+' . $alt . '\b|$)/u', $tail, $m2)) {
            $valPart = trim($m2[1] ?? '');
            $field   = $map[$keyNorm];

            if (isset($seen[$field->value])) {
                $dup[] = $keyNorm;
            } else {
                $seen[$field->value] = true;
                $acc[$field->value]  = $valPart;
            }

            // قصّ ما تم استهلاكه من الذيل، ثم تابع
            $consumedChars = mb_strlen($m2[1] ?? '', 'UTF-8');
            $rest = trim(mb_substr($tail, $consumedChars, null, 'UTF-8'));

            // لو كان المفتاح التالي مباشرة بعد مسافة، نتركه للدورة التالية
            $madeProgress = true;
            continue;
        }

        // إن لم نتمكّن من استخراج قيمة حتى مع lookahead، اعتبر الباقي قيمة
        $field = $map[$keyNorm];
        if (!isset($seen[$field->value])) {
            $seen[$field->value] = true;
            $acc[$field->value]  = trim($tail);
        }
        $rest = '';
        $madeProgress = true;
    }

    if (!$madeProgress) {
        // لم نتعرف لا على نمط النقطتين ولا على نمط المفاتيح المتتابعة
        if (preg_match('/^([^\s:：﹕]+)/u', $line, $mu)) {
            $unknown[] = trim($mu[1]);
        } else {
            $unknown[] = $line;
        }
    }
}


    if (!$matched) {
        // لم نتعرف — سجّل أول كلمة كـ unknown لتسهيل التشخيص
        if (preg_match('/^([^\s:：﹕]+)/u', $line, $mu)) {
            $unknown[] = trim($mu[1]);
        } else {
            $unknown[] = $line;
        }
    }
}



        $warnings = [];
        $data     = new ParsedData();

        // أسماء
        if (isset($acc['sender_name'])) {
            $data->sender_name = trim((string) $acc['sender_name']);
        }

        
        // أسماء (المستلم) — تحقّق وجود فقط
        if (array_key_exists('rec_name', $acc)) {
            $n = trim((string) $acc['rec_name']);
            if ($n === '') {
                $warnings[] = 'E_REC_NAME_MISSING';
            } else {
                $data->rec_name = $n; // لا نفحص "رباعي" هنا
            }
        }


        // هواتف (المستلم) — تحقّق وجود فقط
        if (array_key_exists('rec_mobile', $acc)) {
            $v = trim((string) $acc['rec_mobile']);
            if ($v === '') {
                $warnings[] = 'E_REC_MOBILE_MISSING';
            } else {
                $data->rec_mobile = $v; // لا نطبّع/نفلتر هنا (التطبيع والتحقق في الطبقة الثانية)
            }
        }

                // هواتف (المستلم) — تحقّق وجود فقط
        if (array_key_exists('sender_mobile', $acc)) {
            $v = trim((string) $acc['sender_mobile']);
            if ($v === '') {
                $warnings[] = 'E_SENDER_MOBILE_MISSING';
            } else {
                $data->sender_mobile = $v; // لا نطبّع/نفلتر هنا (التطبيع والتحقق في الطبقة الثانية)
            }
        }


        // 
        // مبلغ — وجود فقط (بدون تطبيع/تحقق هنا)
        if (array_key_exists('amount', $acc)) {
            $s = trim($acc['amount']);
            if ($s === '') {
                $warnings[] = 'E_AMOUNT_MISSING';
            } else {
                $data->amount =  $s; // نمرّرها خام للطبقة الثانية
            }
        }




        // عملة: نحتفظ بما كتبه المستخدم كما هو (خام)
        if (array_key_exists('currency', $acc) && trim((string) $acc['currency']) !== '') {
            $data->currency = trim((string) $acc['currency']);
        }

        // جهة وملاحظة
        // ملاحظة: لا يوجد مفتاح عربي لـ provider في KEY_MAP كما في TS، لذا لن تُملأ هنا عادة.
        if (isset($acc['provider']) && trim((string) $acc['provider']) !== '') {
            $data->provider = trim((string) $acc['provider']);
        }
        if (isset($acc['note']) && trim((string) $acc['note']) !== '') {
            $data->note = trim((string) $acc['note']);
        }

        if (array_key_exists('commission_deducted', $acc)) {
            $ct = TransferParserHelpers::normalizeCommissionType($acc['commission_deducted'] ?? null);
            if ($ct === null) {
                $warnings[] = 'E_COMMISSION_DEDUCTED_INVALID';
            } else {
                $data->commission_deducted = $ct;
            }
        }


        if (!empty($unknown)) {
            $warnings[] = 'E_UNKNOWN_KEYS:' . implode(',', $unknown);
        }
        if (!empty($dup)) {
            $warnings[] = 'E_DUPLICATE_KEYS:' . implode(',', $dup);
        }

        $hardErr    = !empty($unknown) || !empty($dup) || TransferParserHelpers::hasErrorWarnings($warnings);
        $confidence = $hardErr ? 0.6 : 1.0;

        $resp = new ParserResponse();
        $resp->data       = $data;
        $resp->warnings   = $warnings;
        $resp->confidence = $confidence;

        return $resp;
    }


}
