<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class PillarsValidator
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

        // 1) المبلغ
        $amount = $opts['amount'] ?? null;
        if ($amount === null || !is_numeric($amount)) {
            $errs[] = 'رجاءً قم بإدخال مبلغ الحوالة';
        }

        // 2) اسم المستلم (موجود + رباعي)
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

        // 3) رقم هاتف المستلم (محلي 9 أرقام بدون مفتاح دولة)
        $raw = trim((string) ($opts['rec_mobile'] ?? ''));
        if ($raw === '') {
            $errs[] = 'قم بإدخال رقم هاتف المستلم';
        } else {
            // طبيعي الرقم: إزالة +967/00967/967/0 والعلامات غير الرقمية
            $norm  = Phones::normalizeYemenPhone($raw) ?? '';
            // حوّله إلى محلي (بدون مفتاح الدولة). ثم نتحقق.
            $local = (string) preg_replace('/\D+/', '', $norm);

            if (strlen($local) !== 9) {
                $errs[] = 'قم بإدخال رقم هاتف المستلم بشكل صحيح (9 أرقام محلية بدون مفتاح الدولة)';
            }

            if (!preg_match('/^7/u', $local)) {
                $errs[] = 'رقم الهاتف يجب أن يبدأ بـ 7 (رقم جوّال يمني)';
            }
        }

        // رسالة مركّبة: إن وُجد أكثر من خطأ، نجمعها مع " و"
        $message = '';
        if (count($errs) === 1) {
            $message = $errs[0];
        } elseif (count($errs) > 1) {
            // نزيل "رجاءً" من الرسالة الثانية فصاعدًا لتكون الجملة أنظف
            $cleaned = [];
            foreach ($errs as $i => $e) {
                $cleaned[] = ($i === 0) ? $e : preg_replace('/^رجاءً\s*/u', '', $e);
            }
            $message = implode(' و', array_map('trim', $cleaned));
        }

        $out = new PillarsCheck();
        $out->ok      = count($errs) === 0;
        $out->errors  = $errs;
        $out->message = $message;

        return $out;
    }
}
