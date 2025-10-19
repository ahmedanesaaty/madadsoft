<?php
namespace App\Models;
use App\Models\Scopes\PaymentTransferScope;
class PayTransfer extends OutTransfer
{
    public static int $user_Type=1;
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PaymentTransferScope);
    }
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 3;}
}
?>