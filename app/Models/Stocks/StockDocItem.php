<?php

namespace App\Models\Stocks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Items\Item;
// use App\Models\Stocks\Stock;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockDocItem extends Model
{

  protected $fillable = [
    'id',
    'stock_doc_id',
    'stock_id',
    'item_id',
    'location_id',
    "quantity",
    "cost",
    "status",
   ];

    public static function boot(): void
  {
    static::creating(function (StockDocItem $record) {
     // dd($record);

      //dd($item);
      if(!$record['stock_id'])
      {
        $item=Item::find($record['item_id']);
        $stock=$item->getStockFromLocation($record['location_id']);
        $record['stock_id']=$stock->id;

      }


      unset($record['location_id']);
      unset($record['item_id']);

    //dd($record);
    });
    static::updating(function (StockDocItem $record) {
     unset($record['location_id']);
     // dd($record);
    });
      parent::boot();
    //   static::addGlobalScope(new PartySupplierScope);

  }

    public function stock_doc(): BelongsTo{
        return $this->belongsTo(StockDoc::class);
    }
    public function stock(){
        return $this->belongsTo(Stock::class);
    }
    public function item(): BelongsTo{

        return $this->belongsTo(Item::class,'item_id','id');
    }

}
