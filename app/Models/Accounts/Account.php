<?php

namespace App\Models\Accounts;

use IFRS\Reports\AccountStatement;
use IFRS\Models\Account as IfAccount;
use Carbon\Carbon;
use IFRS\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Scopes\AccountSecurityLevelScope;
use App\Traits\EntityScopeTrait;
use App\Traits\Owner\OwnerIdTrait;
use Illuminate\Support\Facades\Auth;
use App\Models\Branch;
use App\Models\Company;

class Account extends IfAccount
{
    use EntityScopeTrait;
    // use OwnerIdTrait;
    protected $fillable = [
        'name',
        'account_type',
        'account_id',
        'currency_id',
        'category_id',
        'entity_id',
        'description',
        'code',
        'security_level',
        'debit_limit',
        "company_id",
        "mobile"
    ];

   
     public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }



}
