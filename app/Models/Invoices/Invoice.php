<?php

namespace App\Models\Invoices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Accounts\Currency;
use App\Models\Location;
use App\Models\User;
use App\Models\BaseEntityModel;
use App\Models\Stocks\StockDoc;

use App\Traits\EntityScopeTrait;


abstract class Invoice extends BaseEntityModel
{
// use EntityScopeTrait;
    protected $table = 'invoices';
    protected $fillable = [
        'invoice_type',
        "payment_type",
        "location_id",
        "user_id",
        "currency_id",
        "stock_doc_id",
        "transaction_id",
        "party_id",
        "invoice_amount",
        "tax_amount",
        "invoice_date",
        "note",
    ];


    public function location(): BelongsTo{
        return $this->belongsTo(Location::class);
    }

    // public function user(): BelongsTo{
    //     return $this->belongsTo(User::class);
    // }

    
    public function currency(): BelongsTo{
        return $this->belongsTo(Currency::class);
    }
   
    public function transaction(): HasOne{
        return $this->hasOne(Transaction::class);
    }
    public function stock_doc(): HasOne{
        return $this->hasOne(StockDoc::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class,'invoice_id',"id");
    }
    abstract public function party();

}
