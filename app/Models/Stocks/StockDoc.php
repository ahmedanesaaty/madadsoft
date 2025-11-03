<?php

namespace App\Models\Stocks;

use App\Models\BaseEntityModel;
use App\Models\Items\Item;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Location;
use App\Models\User;
use App\Traits\HasUserId;
use App\Traits\EntityScopeTrait;


class StockDoc extends BaseEntityModel
{

    use HasUserId;
//    use EntityScopeTrait;
  const OPENING ="Opening_Stock";
  const ADJUSTMENT ="Adjustment";
  const RECEIPT ="Receipt";
  const DELIVERY ="Delivery";
  const SALES ="Sales";
  const PURCHASE ="Purchase";
  const SALES_RETURN="Sales_Return";
  const PURCHASE_RETURN="Purchase_Return";


  // protected  $tabel="strans";
  // public static function boot(): void
  // {
  //   static::creating(function (StockDoc $record) {
  //       // dd($record);
  //      if(is_null($record->stockable_id))
  //      $record->stockable_id= $record->ref_id??0;
  //   });
  //     parent::boot();
  //   //   static::addGlobalScope(new PartySupplierScope);

  // }
    protected $fillable = [

        "operation_type",
        "transaction_type",
        "location_id",
        "transaction_date",
        "user_id",
        "description",
        // "ref_id",                                                                                                                          k]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]]k/k
        'stockable_id',
        'stockable_type',
    ];
    public function location(): BelongsTo{
        return $this->belongsTo(Location::class,'location_id','id');
    }
    public function user(): BelongsTo{
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function items()
    {
      return $this->hasMany(StockDocItem::class,'stock_doc_id','id');
    }





    public function stockable()
    {
        return $this->morphTo();
    }

}
