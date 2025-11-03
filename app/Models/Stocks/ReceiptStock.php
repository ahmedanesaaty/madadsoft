<?php

namespace App\Models\Stocks;
use App\Traits\Stocks\StockDocModelTrait;
class ReceiptStock extends StockDoc
{
    protected $table ="stock_docs";

    const PREFIX = StockDoc::RECEIPT;
    use StockDocModelTrait;
}
