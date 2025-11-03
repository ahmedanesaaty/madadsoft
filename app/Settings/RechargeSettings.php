<?php

namespace App\Settings;
use Spatie\LaravelSettings\Settings;

class RechargeSettings extends Settings
{
    public int $Account_South;
    public int $Account_North;
    public int $cash_account;
    public int $rech_curreny;
    // public int $userId;
    public static function group(): string
    {
        return 'recharge';
    }
}


