<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use App\Traits\CompanySegregatingTrait;

class Commission extends Model
{
   // use CompanySegregatingTrait;
   
    protected $fillable = ['comsionable_id','comsionable_type','exp_com_group','imp_com_group','exp_commission_table','imp_commission_table','imp_amount_percent','exp_amount_percent'];
    protected $casts = [
        'exp_commission_table' => 'array',
        'imp_commission_table' => 'array'
    ];

    public function comsionable()
    {
        return $this->morphTo();
    }

    public function export_commission_group()
{
    return $this->hasOne(CommissionGroup::class, 'id', 'exp_com_group');
}
public function import_commission_group()
{
    return $this->hasOne(CommissionGroup::class, 'id', 'imp_com_group');
}



}
