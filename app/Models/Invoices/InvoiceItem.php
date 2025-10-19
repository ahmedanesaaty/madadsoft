<?php

namespace App\Models\Invoices;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Stocks\Stock;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'stock_id',
        "unit_price",
        "unit_discount",
        "unit_tax_amount",
        "free_qty",
        "quantity",
    ];

    public function invoice(): BelongsTo{
        return $this->belongsTo(Invoice::class);
    }
    public function stock(): BelongsTo{
        return $this->belongsTo(Stock::class);
    }


}
