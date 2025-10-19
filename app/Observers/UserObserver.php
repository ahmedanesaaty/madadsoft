<?php

namespace App\Observers;

use App\Models\Currency;
use App\Models\wallet\Customer_mlti_wallet;
use App\Models\wallet\CustomerWallet;

class UserObserver
{
    public function created(CustomerWallet $user)
    {
        // Create wallets for each currency
        $currencies = Currency::where('is_active', true)->get();
        foreach ($currencies as $currency) {
            Customer_mlti_wallet::create([
                'user_id' => $user->id,
                'currency_id' => $currency->id,
                'balance' => 0.00
            ]);
        }
    }
}
