<?php

namespace App\Models\Invoices;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Parties\Supplier;
use App\Models\transaction;

use App\Traits\Stocks\InvoiceModelSettingTrait;

class PurchaseInvoice extends Invoice
{  
    use InvoiceModelSettingTrait;
    const INVOICE_TYPE=2;
    public function party(): BelongsTo{
        return $this->belongsTo(Supplier::class,'party_id');
    }
    
}
