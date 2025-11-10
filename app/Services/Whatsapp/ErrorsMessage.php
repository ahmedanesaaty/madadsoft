<?php

namespace App\Services\Whatsapp;

class ErrorsMessage{
    public static string  $CurrencyError = <<<'TXT'
    *العملية مرفوضة ❌*
    حدثت مشكلة عند تحديد العملة
    TXT;

    public static string $CommissionAmountError = <<<'TXT'
    *العملية مرفوضة ❌*
    حدثت مشكلة عند تحديد العمولة
    TXT;

    public static string $TargetError = <<<'TXT'
    *العملية مرفوضة ❌*
    حدثت مشكلة عند تحديد الجهة
    TXT;
}
