<?php

namespace App\Models\Parties;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Accounts\Account;
use App\Traits\EntityScopeTrait;
use App\Models\BaseEntityModel;

class  Party extends BaseEntityModel
{
    // use EntityScopeTrait;
    protected $table = 'parties';
    protected $fillable = [
        'name',
        'contact_name',
        "contact_phone",
        "address",
        "party_type",
        "account_id",
        "taxNo",
        "crn",
    ];

    public function account(){
        return $this->belongsTo(Account::class,'account_id','id');
    }
}
