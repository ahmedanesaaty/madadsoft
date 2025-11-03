<?php

namespace App\Traits;
use App\Models\Accounts\Account;
trait DebitBalanceCheckTrait
{
    //

    public function allowDebiting($account_id,$amount):bool
    {
        $account=Account::where('id',$account_id)->first();
        if( ! $account->category->is_debit_limited)
        return true;
    // if($account->)


    }
}
