<?php

namespace App\Models\Accounts;

use IFRS\Interfaces\Assignable;
use IFRS\Interfaces\Clearable;
use IFRS\Traits\Assigning;
use IFRS\Traits\Clearing;
use App\Traits\HasExchangeRateTrait;
use App\Traits\HasDocIdTrait;
use App\Traits\EntityScopeTrait;

class SimpleEntry extends Transaction  implements Assignable, Clearable
{
    use HasExchangeRateTrait;
// use EntityScopeTrait;
    /********** */

    use Assigning;
    use Clearing;
    use HasDocIdTrait;

    const PREFIX = Transaction::JN;
    const DOC_TYPE = 9;
    /**
     * Construct new JournalEntry
     *
     * @param array $attributes
     */
    protected static function  nextDocId():int{
        $max = self::where(['transaction_type'=>self::PREFIX,'doc_type'=>self::DOC_TYPE])->max('doc_id');

        return ($max??0)+1; 
    }
    public function __construct($attributes = [])
    {
        if (!isset($attributes['credited'])) {
            $attributes['credited'] = true;
        }
        $attributes['transaction_type'] = self::PREFIX;
        $attributes['doc_type'] =self::DOC_TYPE;
       

        parent::__construct($attributes);
    }

    
}
