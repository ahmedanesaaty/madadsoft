<?php

namespace App\Traits;
use App\Models\Accounts\Account;
use App\Models\Accounts\LineItem;

trait MainBankAccount
{
    //
    public function account()
    {
        return $this->belongsTo(Account::class)->where('account_type', Account::BANK);
    }
    public function lineItems()
    {
        return $this->hasMany(LineItem::class, 'transaction_id', 'id');
    }
}
