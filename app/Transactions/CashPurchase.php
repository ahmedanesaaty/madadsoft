<?php
namespace App\Transactions;
use  IFRS\Transactions\CashPurchase as ifrsCashPurchase;
use App\Traits\HasExchangeRateTrait;

class CashPurchase extends ifrsCashPurchase
{
    use HasExchangeRateTrait;
}
