<?php

namespace App\Support;

class Ifrs
{
    public static function normalizeAccountType(string $value): string
    {
        $map = [
            "بنك"               => "BANK",
            "نقدية"             => "CASH",
            "ذمم مدينة"         => "RECEIVABLE",
            "ذمم دائنة"         => "PAYABLE",
            "إيراد تشغيلي"      => "OPERATING_REVENUE",
            "إيراد غير تشغيلي"  => "NON_OPERATING_REVENUE",
            "مصروف تشغيلي"      => "OPERATING_EXPENSE",
            "مصروف غير تشغيلي"  => "NON_OPERATING_EXPENSE",
            "أصل متداول"        => "CURRENT_ASSET",
            "أصل غير متداول"    => "NON_CURRENT_ASSET",
            "التزام متداول"      => "CURRENT_LIABILITY",
            "التزام غير متداول"  => "NON_CURRENT_LIABILITY",
            "حقوق ملكية"         => "EQUITY",
            "مراقبة"             => "CONTROL",
        ];

        $trimmed = trim($value);
        return $map[$trimmed] ?? strtoupper($trimmed);
    }
}
