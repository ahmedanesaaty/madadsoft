<?php
namespace App\Models;
use App\Models\Scopes\ImportTransferScope;

class ImportTransfer extends InTransfer
{
    public static int $user_Type=1;
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new ImportTransferScope);
        static::creating(
            function ($model) {
                $model->transfer_type=3;
            }
        );
    }
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 2;}
}
?>