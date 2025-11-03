<?php

namespace App\Models\Whatsapp;

use App\Models\Accounts\Account;
use App\Models\BaseEntityModel;

class Contact extends BaseEntityModel
{
    //
    protected $fillable = ['account_id','name','mobile','active','name','transfer_type','target','currency','name_teller_account'];
    protected $casts = [
        'active' => 'boolean',
        'transfer_type' => 'integer',
    ];
    protected $attributes = [
        'active' => true,
        'transfer_type' => 1,
    ];
    protected $table = 'contacts';

   public function account(){
    return $this->belongsTo(Account::class,'account_id','id');
   }


}
