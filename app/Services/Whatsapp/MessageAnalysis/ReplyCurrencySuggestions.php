<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class ReplyCurrencySuggestions
{
    /** مكافئ CURRENCY_OPTIONS_AR */
    private const CURRENCY_OPTIONS_AR = 'ريال يمني / سعودي / دولار';

    /**
     * يبني النص الكامل للرسالة التحذيرية مع القالب وخيارات العملة.
     * مكافئ replyCurrencySuggestions(...) لكن بدون الإرسال؛ يُرجع النص فقط.
     *
     * @param array<string,mixed>|null $parsed
     */
    public static function buildText(?array $parsed): string
    {
        $p = $parsed ?? [];

        $template = self::buildTemplateWithOptions($p);

        return <<<'HDR'
⚠️ هناك خطأ في تحديد "العملة".
الرجاء إعادة إرسال نفس القالب مع اختيار عملة واحدة فقط من الخيارات داخل الحقل:

HDR
        . $template . "\n";
    }

    /* ===================== Helpers (مطابقة للـ TS) ===================== */

    /** @param array<string,mixed> $p */
    private static function buildTemplateWithOptions(array $p): string
    {
        $lines = [];

        if (self::has($p['sender_name'] ?? null))   { $lines[] = self::line('المرسل',        $p['sender_name']); }
        if (self::has($p['rec_name'] ?? null))      { $lines[] = self::line('المستلم',       $p['rec_name']); }
        if (self::has($p['sender_mobile'] ?? null)) { $lines[] = self::line('هاتف المرسل',   $p['sender_mobile']); }
        if (self::has($p['rec_mobile'] ?? null))    { $lines[] = self::line('هاتف المستلم',  $p['rec_mobile']); }
        if (self::has($p['amount'] ?? null))        { $lines[] = self::line('المبلغ',        $p['amount']); }

        // حقل العملة يظهر دائمًا ليختار منه المستخدم
        $lines[] = 'العملة: ' . self::CURRENCY_OPTIONS_AR;

        if (self::has($p['provider'] ?? null)) { $lines[] = self::line('الجهة',   $p['provider']); }
        if (self::has($p['note'] ?? null))     { $lines[] = self::line('ملاحظة', $p['note']); }

        return implode("\n", $lines);
    }

    private static function has(mixed $v): bool
    {
        if ($v === null) return false;
        return trim((string) $v) !== '';
    }

    private static function line(string $label, mixed $v): string
    {
        $s = trim((string) ($v ?? ''));
        return "{$label}: {$s}";
    }
}
