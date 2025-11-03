<?php

namespace App\Traits;
use App\Models\CommissionGroup;
use App\Models\Commission;
use App\Models\Accounts\Currency;

use Illuminate\Support\Facades\Auth;
use IFRS\Models\ExchangeRate;


trait HasCommissionTrait
{
    //    protected $fillable = ['comsionable_id','comsionable_type','exp_com_group','imp_com_group','exp_commission_table','imp_commission_table','imp_amount_percent','exp_amount_percent'];


public function commission()
{
        return $this->morphOne(Commission::class, 'comsionable');
}
protected  function comm_table($type=1)
{
    $commission_table=[];

    // $query =$this->commission()->getQuery() ;
    // $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());//str_replace_array('?', $query->getBindings(), $query->toSql());
    // dd($sql);
 //  dd($this->commission()->toSql());
    $big_amount=0;
    if ($type==1)
    {
       if($this->commission?->imp_commission_table) 
       {
        $commission_table=$this->commission->imp_commission_table;
        $big_amount=$this->commission->imp_amount_percent;

       }
          
        else
        {
            if($this->commission)
            {
                $comGroup=CommissionGroup::where('id',$this->commission->imp_com_group)->first();
                if($comGroup)
                {
                    $commission_table= $comGroup->commission_table;
                    $big_amount=$comGroup->big_amount_percent;
                }

            }
            
           

        }

    }
    else
    {

        if($this->commission?->exp_commission_table) 
       {
        $commission_table=$this->commission->exp_commission_table;
        $big_amount=$this->commission->exp_amount_percent;

       }
          
        else
        {
            if($this->commission)
            {
                $comGroup=CommissionGroup::where('id',$this->commission->exp_com_group)->first();
                if($comGroup)
                {
                    $commission_table= $comGroup->commission_table;
                    $big_amount=$comGroup->big_amount_percent;
                }
           }
            

        }

    }
    return [$commission_table,$big_amount];
}

public  function get_commission($amount,$currency_id,$type=1){


    if($currency_id != Auth::user()->entity->currency_id)
    {
//         $query =ExchangeRate::where('currency_id',$currency_id)->latest()->getQuery() ;
//     $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());//str_replace_array('?', $query->getBindings(), $query->toSql());
//    // dd($sql);
        $currency= Currency::where('id',$currency_id)->first();
      
     // dd( $currency, $currency->latestExchangeRate);
        $amount=$amount *  $currency->latestExchangeRate->rate;
    }
    list($commission_table,$big_amount) =self::comm_table($type);
    // dd($commission_table,$big_amount);
    $to_amount = array_column($commission_table, 'to_amount');
    array_multisort($to_amount, SORT_ASC, $commission_table);
    $arr2= array_filter($commission_table, function($comm) use ($amount) {
        return $comm['to_amount'] >= $amount;
    });
//    dd($arr2,$amount);
    if($arr2)
    {
        //reset($arr2);
        $com = round(current($arr2)['com']);
        return $com ;
         ;
    }
   // if($big_amount)
   $com = round($amount * $big_amount);
   //dd(($amount * $big_amount), number_format(($amount * $big_amount)));
     return $com ;
    // return 0;
    }
    
}
