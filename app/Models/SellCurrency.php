<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\SellCurrencyScope;
use App\Traits\HasDocIdTrait;
class SellCurrency extends SellBuyCurrency
{
    use HasDocIdTrait;
    protected static function nextDocId():int{
        $max = self::where('operation_type',1)->max('doc_id');
        return ($max??0)+1; 
    }
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new SellCurrencyScope);
    }
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 6;}
}
