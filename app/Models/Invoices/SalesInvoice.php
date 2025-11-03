<?php

namespace App\Models\Invoices;
use App\Models\Parties\Customer;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Stocks\InvoiceModelSettingTrait;
class SalesInvoice extends Invoice
{
    use InvoiceModelSettingTrait;
    const INVOICE_TYPE=1;
    public function party(): BelongsTo{
        return $this->belongsTo(Customer::class,'party_id');
    }
}
