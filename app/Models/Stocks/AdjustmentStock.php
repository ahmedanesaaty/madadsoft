<?php

namespace App\Models\Stocks;

use App\Traits\Stocks\StockDocModelTrait;
class AdjustmentStock extends StockDoc
{
    protected $table ="stock_docs";
    const PREFIX = StockDoc::ADJUSTMENT;
    use StockDocModelTrait;
}

