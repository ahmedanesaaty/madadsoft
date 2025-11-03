<?php
namespace App\Transactions;
use  IFRS\Transactions\JournalEntry as ifrsCashSale;
use App\Traits\HasExchangeRateTrait;

class CashSale extends ifrsCashSale
{
    use HasExchangeRateTrait;
}
