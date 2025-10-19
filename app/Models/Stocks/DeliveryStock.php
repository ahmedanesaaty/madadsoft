<?php
namespace App\Models\Stocks;
use App\Traits\Stocks\StockDocModelTrait;
class DeliveryStock extends StockDoc
{
    protected $table ="stock_docs";
    const PREFIX = StockDoc::DELIVERY;
    use StockDocModelTrait;
}
