<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;
use Illuminate\Support\Facades\Auth;

class AccountSetting extends Settings
{
    public int $transfer;
    
    public int $sell_buy;

    public int $comm_account;

    public int $cashAcc_category;
    public int $targetAcc_category;
    public int $customerAcc_category;
    public string $madaUrl;
    public string $madaToken;
    public static function group(): string
    {
        // dd('company0'.Auth::user()->company_id);
        return 'company0'.Auth::user()->company_id;
    }
}