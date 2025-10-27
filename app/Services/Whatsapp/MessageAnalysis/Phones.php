<?php

declare(strict_types=1);

namespace App\Services\Whatsapp\MessageAnalysis;

final class Phones
{
    public static function normalizeYemenPhone(?string $raw): ?string
    {
        $s = (string)($raw ?? '');
        // إزالة كل ما ليس أرقام
        $s = (string) preg_replace('/\D+/', '', $s);

        if (str_starts_with($s, '00967')) {
            $s = substr($s, 5);
        } elseif (str_starts_with($s, '0967')) {
            $s = substr($s, 4);
        } elseif (str_starts_with($s, '967')) {
            $s = substr($s, 3);
        }

        // إزالة 00 في البداية إن وجدت
        $s = (string) preg_replace('/^00/', '', $s);
        // إزالة الأصفار الزائدة في البداية
        $s = (string) preg_replace('/^0+/', '', $s);

        // أخذ آخر 9 أرقام إن كانت أطول
        if (strlen($s) >= 9) {
            $s = substr($s, -9);
        }

        // يجب أن يبدأ بـ 7 ويتبعه 8 أرقام
        if (!preg_match('/^7\d{8}$/', $s)) {
            return null;
        }

        return $s;
    }
}
