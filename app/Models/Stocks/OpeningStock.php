<?php

namespace App\Models\Stocks;
use App\Traits\Stocks\StockDocModelTrait;
class OpeningStock extends StockDoc
{
   protected $table ="stock_docs";
   const PREFIX = StockDoc::OPENING;
   use StockDocModelTrait;
}
