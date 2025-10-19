<?php

namespace App\Traits;
use Illuminate\Support\Facades\Auth;
use App\Models\Accounts\Account;
use App\Models\Transaction;

use App\Models\Scopes\EntityScope;


trait Transfer
{
    //


    public static function bootTransfer()
    {
       // static::addGlobalScope(new EntityScope);

        static::creating(
            function ($model) {

                // only users can be created without requiring to be logged on
//                if (!Auth::check() && !is_a($model, config('ifrs.user_model'))) {
//                    throw new UnauthorizedUser();
//                }

                if (Auth::check() && is_null($model->entity_id)) {
                    $model->entity_id = Auth::user()->entity->id;
                    
                }
                if (!is_null($model->account_id && is_null($model->transfer_type))) {
                   $account =Account::where('id',$model->account_id)->first();    
                   $model->transfer_type =( $account->account_type=='BANK')? 1:2 ;               
                }
                if(is_null($model->note))
                $model->note=' ';
            if(is_null($model->docId))
            {
                $maxid= $model::where("account_id",$model->account_id)->max("docId");

           //     dd($maxid);
                $model->docId=($maxid??0)+1;
            }
          
                $model->express=self::generateExpress();
                //$model->state="pending";



               
            }
        );
        return null;
    }

    /**
     * Model's Parent Entity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entity()
    {
        return $this->BelongsTo(Entity::class);
    }


    static function generateExpress($length=10) {
        // Generate a UUIDv4
        $uuid = bin2hex(random_bytes(16));
        
        // Convert the UUID to a numeric string
        $numericString = preg_replace('/[^0-9]/', '', $uuid);
        
        // Ensure the numeric string is long enough
        while (strlen($numericString) < $length) {
            $uuid = bin2hex(random_bytes(16));
            $numericString .= preg_replace('/[^0-9]/', '', $uuid);
        }
        
        // Extract a 10-digit sequence
        return substr($numericString, 0, $length);
    }
}
