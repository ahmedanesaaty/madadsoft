<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class TransferParserStrict
{
    /** مكافئ KEY_MAP باستخدام enum (أقرب لفكرة keyof) */
    /** @var array<string, ParsedField> */
    private const KEY_MAP = [
        'المرسل'        => ParsedField::SenderName,
        'المستلم'       => ParsedField::RecName,
        'هاتف المرسل'   => ParsedField::SenderMobile,
        'هاتف المستلم'  => ParsedField::RecMobile,
        'المبلغ'        => ParsedField::Amount,
        'العملة'        => ParsedField::Currency,
        'ملاحظة'        => ParsedField::Note,
        // ملاحظة: لا يوجد مفتاح عربي لـ provider في TS، أبقيناه خارج الخريطة كما هو.
    ];

    /**
     * مكافئ export function parseTransferMessageStrict(text, ctx?)
     *
     * @param  string         $text
     * @param  ParserCtx|null $ctx
     * @return ParserResponse
     */
    public static function parseTransferMessageStrict(string $text, ?ParserCtx $ctx = null): ParserResponse
    {
        $lines   = self::normalizeLines($text);
        $seen    = [];
        $unknown = [];
        $dup     = [];

        /** @var array<string,string> $acc */
        $acc = [];

        foreach ($lines as $line) {
            if (!preg_match('/^(.+?)\s*:\s*(.*)$/u', $line, $m)) {
                continue;
            }
            $key = trim($m[1]);
            $val = trim($m[2]);

            if (!array_key_exists($key, self::KEY_MAP)) {
                $unknown[] = $key;
                continue;
            }

            if (isset($seen[$key])) {
                $dup[] = $key;
                continue;
            }
            $seen[$key] = true;

            // ← هنا تحديدًا تضع السطرين الذين سألت عنهم
            $field = self::KEY_MAP[$key];
            $acc[$field->value] = $val;
        }

        $warnings = [];
        $data     = new ParsedData();

        // أسماء
        if (isset($acc['sender_name'])) {
            $data->sender_name = trim((string) $acc['sender_name']);
        }

        if (isset($acc['rec_name'])) {
            $n = trim((string) $acc['rec_name']);
            if (!self::isQuadArabicName($n)) {
                $warnings[] = 'E_REC_NAME_NOT_QUAD';
            }
            $data->rec_name = $n;
        }

        // هواتف
        if (isset($acc['rec_mobile'])) {
            $p = Phones::normalizeYemenPhone((string) $acc['rec_mobile']);
            if (!$p) {
                $warnings[] = 'E_REC_MOBILE_INVALID';
            } else {
                $data->rec_mobile = $p;
            }
        }

        if (isset($acc['sender_mobile'])) {
            $p = Phones::normalizeYemenPhone((string) $acc['sender_mobile']);
            if (!$p) {
                $warnings[] = 'W_SENDER_MOBILE_INVALID';
            } else {
                $data->sender_mobile = $p; // ← هذا هو التخزين المطلوب
            }
        }

        // مبلغ
        if (isset($acc['amount'])) {
            $n = self::parseAmount((string) $acc['amount']);
            if ($n === null) {
                $warnings[] = 'E_AMOUNT_INVALID';
            } else {
                $data->amount = $n;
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

        if (!empty($unknown)) {
            $warnings[] = 'E_UNKNOWN_KEYS:' . implode(',', $unknown);
        }
        if (!empty($dup)) {
            $warnings[] = 'E_DUPLICATE_KEYS:' . implode(',', $dup);
        }

        $hardErr    = !empty($unknown) || !empty($dup) || self::hasErrorWarnings($warnings);
        $confidence = $hardErr ? 0.6 : 1.0;

        $resp = new ParserResponse();
        $resp->data       = $data;
        $resp->warnings   = $warnings;
        $resp->confidence = $confidence;

        return $resp;
    }

    /* ========================= Helpers ========================= */

    private static function toLatinDigits(string $s): string
    {
        static $mapAr = ['٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'];
        static $mapFa = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'];
        $s = strtr($s, $mapAr);
        $s = strtr($s, $mapFa);
        return $s;
    }

    private static function normalizeLines(string $text): array
    {
        $t = self::toLatinDigits((string) $text);
        $t = (string) preg_replace('/[\x{200f}\x{200e}\x{202a}-\x{202e}]/u', '', $t);
        $t = (string) preg_replace('/[﹕：]+/u', ':', $t);
        $t = str_replace("\r\n", "\n", $t);

        $lines = explode("\n", $t);
        $out   = [];
        foreach ($lines as $l) {
            $l = (string) preg_replace('/\s+/u', ' ', trim($l));
            if ($l !== '') $out[] = $l;
        }
        return $out;
    }

    private static function isQuadArabicName(string $v): bool
    {
        $parts = array_values(array_filter(preg_split('/\s+/u', trim($v)) ?: []));
        if (count($parts) < 4) return false;
        foreach ($parts as $w) {
            if (!preg_match('/^[\x{0621}-\x{064A}]+$/u', $w)) return false;
        }
        return true;
    }

    private static function parseAmount(string $v): ?int
    {
        $s = (string) preg_replace('/[^\d]/u', '', (string) $v);
        if ($s === '') return null;
        $n = (int) $s;
        return ($n > 0) ? $n : null;
    }

    private static function hasErrorWarnings(array $warnings): bool
    {
        foreach ($warnings as $w) {
            if (str_starts_with($w, 'E_')) return true;
        }
        return false;
    }
}
