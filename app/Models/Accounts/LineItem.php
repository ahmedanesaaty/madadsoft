<?php

namespace App\Models\Accounts;
use App\Traits\EntityScopeTrait;
use App\Traits\DisableEntityScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use IFRS\Models\LineItem as IfLineItem;
use IFRS\Exceptions\NegativeAmount;
use IFRS\Exceptions\NegativeQuantity;
use IFRS\Exceptions\PostedTransaction;
use Illuminate\Database\Eloquent\Model;

class LineItem extends IfLineItem
{
    use DisableEntityScopeTrait;
    use EntityScopeTrait;
    // public function account()
    // {
    //     return $this->belongsTo(Account::class)->whereNot('account_type',Account::BANK);
    // }
    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'line_item_id', 'id');
    }

    /**
     * LineItem Transaction.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * LineItem Account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account()
    {
       // dd('child line item');
        return $this->belongsTo(Account::class);
    }
    // public function save(array $options = []): bool
    // {
    //     if ($this->amount < 0) {
    //         throw new NegativeAmount("LineItem");
    //     }
        
    //     if ($this->quantity < 0) {
    //         throw new NegativeQuantity();
    //     }

    //     if (!is_null($this->transaction) && count($this->transaction->ledgers) > 0 && $this->isDirty()) {
    //         throw new PostedTransaction("change a LineItem of");
    //     }

    //     $save = parent::save();
    //     $this->applyVats();

    //     // reload vats to reflect changes
    //     $this->load('appliedVats');

    //     return $save;

    // }
}
