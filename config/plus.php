<?php
use App\Models\Stocks\StockDoc;
return[

    'StockDocs' => [
        // Client Transactions
        StockDoc::OPENING => 'مخزون افتتاحي',
        StockDoc::ADJUSTMENT => 'تسوية مخزون',
        StockDoc::RECEIPT => 'إستلام مخزني',
        StockDoc::DELIVERY => 'صرف مخزني',
        StockDoc::SALES => 'فاتورة مبيعات ',
        StockDoc::PURCHASE => 'فاتورة مشتريات',
        StockDoc::SALES_RETURN => 'مردود مبيعات',
        StockDoc::PURCHASE_RETURN => 'مردود مشتريات',
      
    ],
    'StockDocsType' => [
        // 1 In qty,2 out qty,3 in and out
        StockDoc::OPENING => 1,
        StockDoc::ADJUSTMENT => 2,
        StockDoc::RECEIPT => 1,
        StockDoc::DELIVERY => 2,
        StockDoc::SALES => 2,
        StockDoc::PURCHASE => 1,
        StockDoc::SALES_RETURN => 1,
        StockDoc::PURCHASE_RETURN => 2,
      
    ],
];