<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class PillarsValidator extends TransferParserHelpers
{
    /**
     * // src/utils/validation.ts
     * يتحقق من الأركان الأساسية:
     * - المبلغ
     * - اسم المستلم (رباعي على الأقل)
     * - رقم هاتف المستلم
     */
   public static function validatePillars(array $opts): PillarsCheck
{
    $errs = [];

// 1) المبلغ (إلزامي: وجود + صلاحية عبر tryParseAmount)
$rawAmount = $opts['amount'] ?? null;
$rawAmount = is_string($rawAmount) ? trim($rawAmount) : $rawAmount;

if ($rawAmount === null || $rawAmount === '') {
    $errs[] = 'رجاءً قم بإدخال مبلغ الحوالة';        // مفقود
} else {
    $normalized = TransferParserHelpers::parseAmount((string) $rawAmount);
    if ($normalized === null) {
        $errs[] = 'مبلغ الحوالة غير صحيح';           // موجود لكن غير صحيح
    }
}



    // 2) اسم المستلم (رباعي)
    $name = trim((string) ($opts['rec_name'] ?? ''));
    $name = (string) preg_replace('/\s{2,}/u', ' ', $name);
    if ($name === '') {
        $errs[] = 'رجاءً قم بإدخال اسم المستلم';
    } else {
        $parts = array_values(array_filter(preg_split('/\s+/u', $name) ?: []));
        if (count($parts) < 4) {
            $errs[] = 'قم بإدخال اسم المستلم كاملاً (رباعي على الأقل)';
        }
    }

    // 3) رقم هاتف المستلم (محلي 9 أرقام ويبدأ بـ 7)
    $raw = trim((string) ($opts['rec_mobile'] ?? ''));
    if ($raw === '') {
        $errs[] = 'قم بإدخال رقم هاتف المستلم';
    } else {
        $norm = Phones::normalizeYemenPhone($raw);
        if ($norm === null) {
            $errs[] = 'قم بإدخال رقم هاتف المستلم بشكل صحيح (9 أرقام محلية ويبدأ بـ 7)';
        }
    }

    // 4) اسم المرسل (اختياري: إن وُجد يجب أن يكون ثلاثيًا على الأقل)
    $senderName = trim((string) ($opts['sender_name'] ?? ''));
    $senderName = (string) preg_replace('/\s{2,}/u', ' ', $senderName);
    if ($senderName !== '') {
        $senderParts = array_values(array_filter(preg_split('/\s+/u', $senderName) ?: []));
        if (count($senderParts) < 3) {
            $errs[] = 'قم بإدخال اسم المرسل كاملاً (ثلاثي على الأقل)';
        }
    }

    // 5) رقم هاتف المرسل (اختياري: إن وُجد يجب أن يكون 9 أرقام ويبدأ بـ 7)
    $rawSender = trim((string) ($opts['sender_mobile'] ?? ''));
    if ($rawSender !== '') {
        $normSender = Phones::normalizeYemenPhone($rawSender);
        if ($normSender === null) {
            $errs[] = 'رقم هاتف المرسل يجب أن يكون محليًا من 9 أرقام ويبدأ بـ 7';
        }
    }



    // صياغة رسالة موحّدة
    $message = '';
    if (count($errs) === 1) {
        $message = $errs[0];
    } elseif (count($errs) > 1) {
        $cleaned = [];
        foreach ($errs as $i => $e) {
            $cleaned[] = ($i === 0) ? $e : preg_replace('/^رجاءً\s*/u', '', $e);
        }
        $message = implode(' و', array_map('trim', $cleaned));
    }

// ===== بدّل كتلة بناء الرسالة الحالية بهذه =====
$message = self::formatWhatsAppErrors($errs);

$out = new PillarsCheck();
$out->ok      = count($errs) === 0;
$out->errors  = $errs;
$out->message = $message;

return $out;

}

private static function formatWhatsAppErrors(array $errs): string
{
    if (empty($errs)) return '';

    $lines = [];
    foreach ($errs as $e) {
        $e = trim((string)$e);

        // مبسّط: خرائط لعباراتك الحالية -> صياغة قصيرة واضحة
if (preg_match('/مبلغ\s*الحوال[هة]\s*غير\s*صحيح/u', $e))                  {$lines[] = 'المبلغ: غير صحيح';continue;}

        if (preg_match('/^قم بإدخال اسم المستلم كاملاً/u', $e))               { $lines[] = 'اسم المستلم: رباعي على الأقل'; continue; }
        if (preg_match('/^قم بإدخال اسم المستلم/u', $e))                      { $lines[] = 'اسم المستلم: مطلوب'; continue; }

        if (preg_match('/^قم بإدخال رقم هاتف المستلم بشكل صحيح/u', $e))       { $lines[] = 'هاتف المستلم: 9 أرقام ويبدأ بـ 7'; continue; }
        if (preg_match('/^قم بإدخال رقم هاتف المستلم/u', $e))                 { $lines[] = 'هاتف المستلم: مطلوب'; continue; }

        if (preg_match('/^قم بإدخال اسم المرسل كاملاً/u', $e))                { $lines[] = 'اسم المرسل: ثلاثي على الأقل'; continue; }

        if (preg_match('/^رقم هاتف المرسل يجب أن يكون محلي/u', $e))           { $lines[] = 'هاتف المرسل: 9 أرقام ويبدأ بـ 7'; continue; }

        // احتياط: لو رسالة غير معروفة، نضيفها كما هي لكن مختصرة
        $lines[] = preg_replace('/^رجاءً\s*/u', '', $e);
    }

    // إزالة التكرارات إن وجدت
    $lines = array_values(array_unique($lines));

    // صيغة نهائية قصيرة ونظيفة
    return "*حدث خطأ عند إرسال البيانات :*\n• " . implode("\n• ", $lines);
}




}
