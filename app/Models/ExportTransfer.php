<?php
namespace App\Models;
use App\Models\Scopes\ExportTransferScope;

class ExportTransfer extends OutTransfer
{
    public static int $user_Type=1;
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new ExportTransferScope);
        static::creating(
            function ($model) {
                $model->payment_type=3;
            }
        );
    }
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 4;}
}
?>