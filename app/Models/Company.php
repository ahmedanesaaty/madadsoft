<?php

namespace App\Models;
use App\Models\Scopes\CompanyEntityScope;
use App\Traits\AssignCompanyReportingCurrencyTrait;
use App\Traits\CompanySettingTrait;
use App\Models\Accounts\Entity;
class Company extends Entity
{
    const USER_TYPE=3;
    use AssignCompanyReportingCurrencyTrait;
    use CompanySettingTrait;

    protected $table = 'ifrs_entities';
    public function __construct($attributes = [])
    {
        $attributes['parent_id'] = null;
        $attributes['locale'] ="ar_BH";

        parent::__construct($attributes);
    }


    public function setting()
  {
    return $this->hasOne(CompanySetting::class, 'company_id', 'id');    
  }

  public static function boot(): void
    {
        parent::boot();
         static::addGlobalScope(new CompanyEntityScope);
      
    }

    public function branches()
    {
        return $this->hasMany(Branch::class,"parent_id","id");
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    
    public function parent()
    {
        return $this->belongsTo(Company::class,'parent_id');
    }

}
