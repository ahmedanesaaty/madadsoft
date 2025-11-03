<?php

namespace App\Models\Accounts;
use IFRS\Interfaces\Sells;

use IFRS\Traits\Selling;

use App\Traits\EntityScopeTrait;
use App\Traits\HasDocIdTrait;

class CashSale extends Transaction  implements Sells
{
    // use EntityScopeTrait;
    use HasDocIdTrait;

    use \App\Traits\MainBankAccount;
   


    use Selling;

    /**
     * Transaction Number prefix
     *
     * @var string
     */

    const PREFIX = Transaction::CS;
    const DOC_TYPE = 7;
    /**
     * Construct new CashSale
     *
     * @param array $attributes
     */
    protected static function nextDocId():int{
        $max = self::where('transaction_type',self::PREFIX)->max('doc_id');
        return ($max??0)+1; 
    }
    public function __construct($attributes = [])
    {
        $attributes['credited'] = false;
        $attributes['transaction_type'] = self::PREFIX;
        $attributes['doc_type'] = self::DOC_TYPE;

        parent::__construct($attributes);
    }

    /**
     * Validate CashSale Main Account
     */
    public function save(array $options = []): bool
    {
        if (is_null($this->account) || $this->account->account_type != Account::BANK) {
            throw new MainAccount(self::PREFIX, Account::BANK);
        }

        return parent::save();
    }
}
