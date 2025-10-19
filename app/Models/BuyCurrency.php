<?php

namespace App\Models;
use App\Models\Scopes\BuyCurrencyScope;
use App\Traits\HasDocIdTrait;
class BuyCurrency extends SellBuyCurrency
{
    use HasDocIdTrait;
    
    protected static function nextDocId():int{
        $max = self::where('operation_type',2)->max('doc_id');
        return ($max??0)+1; 
    }
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new BuyCurrencyScope);
        static::creating(
            function ($model) {
                $model->operation_type=2;
            }
        );
    }
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 5;}
}
