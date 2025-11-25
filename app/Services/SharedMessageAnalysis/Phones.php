<?php

declare(strict_types=1);

namespace App\Services\SharedMessageAnalysis;

final class Phones
{
    public static function normalizeYemenPhone(?string $raw): ?string
{
    // حوّل إلى نص ثم أزل أي شيء غير الأرقام
    $s = (string) ($raw ?? '');
    $s = (string) preg_replace('/\D+/', '', $s);

    if ($s === '') {
        return null;
    }

    // التعامل مع صيغ مفتاح اليمن في البداية إن وُجدت
    if (str_starts_with($s, '00967')) {
        $s = substr($s, 5);   // نحذف 00967
    } elseif (str_starts_with($s, '0967')) {
        $s = substr($s, 4);   // نحذف 0967
    } elseif (str_starts_with($s, '967')) {
        $s = substr($s, 3);   // نحذف 967
    } elseif (str_starts_with($s, '00')) {
        // أي "00" مع كود دولة غير 967 → ليس رقم يمني
        return null;
    }

    // السماح برقم محلي مع صفر في البداية مثل 0777xxxxxxx
    $s = (string) preg_replace('/^0+/', '', $s);

    // هنا يجب أن يكون الطول بالضبط 9 وإلا نرفض
    if (strlen($s) !== 9) {
        return null;
    }

    // يجب أن يبدأ بـ 7 ويتبعه 8 أرقام
    if (!preg_match('/^7\d{8}$/', $s)) {
        return null;
    }

    return $s;
}

}
