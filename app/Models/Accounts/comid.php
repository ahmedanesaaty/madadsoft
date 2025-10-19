<?php

namespace App\Models\Accounts;
use Carbon\Carbon;

use IFRS\Models\Entity as IFEntity;
use App\Traits\HasCommissionTrait;
use Illuminate\Support\Facades\Auth;
use App\Models\Scopes\BranchEntityScope;
use Spatie\Permission\Traits\HasRoles;
use IFRS\Exceptions\MissingReportingCurrency;
use App\Traits\Owner\OwnerIdTrait;
use IFRS\Models\ExchangeRate;

class Entity extends IFEntity
{
    protected $table = 'ifrs_entities';
    // use HasRoles;
    use HasCommissionTrait;
    use OwnerIdTrait;
    public function getReportingCurrencyAttribute(): Currency
    {
       // dd($this->currency);
        if (is_null($this->currency) && is_null($this->parent)) {
            throw new MissingReportingCurrency($this->name);
        }

        return is_null($this->parent) ? $this->currency : $this->parent->currency;
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    public function parent()
    {
        return $this->belongsTo(Entity::class);
    }
    // protected $guard_name = 'web'; // or whatever guard you want to use


    public function getDefaultRateAttribute(): ExchangeRate
    {

        $now = Carbon::now();
        $existing = ExchangeRate::where([
            "company_id" => $this->company_id,
            "currency_id" => $this->currency_id,
        ])->where("valid_from", "<=", $now)
            ->first();
// dd($this->company_id,$this->currency_id, $existing);
        if (!is_null($existing)) {
            return $existing;
        }

 
    }


}
