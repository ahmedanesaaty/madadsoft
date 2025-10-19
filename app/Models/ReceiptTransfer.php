<?php
namespace App\Models;
use App\Models\Scopes\ReceiptTransferScope;

class ReceiptTransfer extends InTransfer
{
   

    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new ReceiptTransferScope);
    }

}
?>