<?php

namespace App\Traits\Stocks;

use App\Models\Stocks\AdjusmentStock;
use App\Models\Stocks\DeliveryStock;
use App\Models\Stocks\OpeningStock;
use App\Models\Stocks\ReceiptStock;
 use App\Models\Stocks\Stock;

use App\Models\Items\Item;
use App\Models\Items\ItemCategory;
use App\Models\Items\Metric;
use App\Models\Items\Tax;

use App\Models\Invoices\PurchaseInvoice;
use App\Models\Invoices\SalesInvoice;

use App\Models\Parties\Customer;
use App\Models\Parties\Supplier;


use App\Models\Location;

trait TenantRelationTrait
{
    
    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }
    public function itemCategories()
    {
        return $this->hasMany(ItemCategory::class);
    }
    public function metrics()
    {
        return $this->hasMany(Metric::class);
    }
    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }
    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class);
    }
    public function salesInvoices()
    {
        return $this->hasMany(SalesInvoice::class);
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
    public function suppliers()
    {
        return $this->hasMany(Supplier::class);
    }
    public function adjusmentStocks()
    {
        return $this->hasMany(AdjusmentStock::class);
    }
    public function openingStocks()
    {
        return $this->hasMany(OpeningStock::class);
    }
    public function deliveryStocks()
    {
        return $this->hasMany(DeliveryStock::class);
    }
    public function receiptStocks()
    {
        return $this->hasMany(ReceiptStock::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    
}
