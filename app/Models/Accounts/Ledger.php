<?php

namespace App\Models\Accounts;
use IFRS\Models\Ledger as IFLedger;
use App\Traits\EntityScopeTrait;
use App\Traits\DisableEntityScopeTrait;


class Ledger extends IFLedger
{
    use DisableEntityScopeTrait;
    use EntityScopeTrait;
   
    public function entity(){
        return $this->belongsTo(Entity::class);
    }
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Ledger Post Account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function postAccount()
    {
        return $this->hasOne(Account::class, 'id', 'post_account');
    }

    /**
     * Ledger Folio Account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function folioAccount()
    {
        return $this->hasOne(Account::class, 'id', 'folio_account');
    }

    /**
     * Ledger Folio Account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function currency()
    {
        return $this->hasOne(currency::class, 'id', 'currency_id');
    }

    /**
     * Ledger LineItem.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lineItem()
    {
        return $this->belongsTo(LineItem::class, 'line_item_id', 'id');
    }

    

}
