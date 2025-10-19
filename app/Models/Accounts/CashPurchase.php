<?php

namespace App\Models\Accounts;

 use App\Traits\EntityScopeTrait;
 use IFRS\Interfaces\Buys;

 use IFRS\Traits\Buying;
 use App\Traits\HasDocIdTrait;
class CashPurchase extends Transaction implements Buys
{
    // use EntityScopeTrait;

    use \App\Traits\MainBankAccount;    
    use Buying;
use HasDocIdTrait;
    /**
     * Transaction Number prefix
     *
     * @var string
     */

    const PREFIX = Transaction::CP;
    const DOC_TYPE = 8;
    /**
     * Construct new CashPurchase
     *
     * @param array $attributes
     */
    protected static function nextDocId():int{
        $max = self::where('transaction_type',self::PREFIX)->max('doc_id');
        return ($max??0)+1; 
    }
    public function __construct($attributes = [])
    {
        $attributes['credited'] = true;
        $attributes['transaction_type'] = self::PREFIX;
        $attributes['doc_type'] = self::DOC_TYPE;

        parent::__construct($attributes);
    }

    /**
     * Validate CashPurchase Main Account
     */
    public function save(array $options = []): bool
    {
        if (is_null($this->account) || $this->account->account_type != Account::BANK) {
            throw new MainAccount(self::PREFIX, Account::BANK);
        }

        return parent::save();
    }
}
