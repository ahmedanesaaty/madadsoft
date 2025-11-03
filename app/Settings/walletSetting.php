<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class walletSettings extends Settings
{
    public int $wallet_Account;
    public int $wallet_Comm_Account;
    public int $Offer_Comm;

    // public int $userId;
    public static function group(): string
    {
        return 'wallet';
    }
}
