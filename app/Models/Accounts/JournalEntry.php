<?php
namespace App\Models\Accounts;
use App\Traits\HasExchangeRateTrait;
use IFRS\Interfaces\Assignable;
use IFRS\Interfaces\Clearable;
use IFRS\Traits\Assigning;
use IFRS\Traits\Clearing;
use IFRS\Exceptions\InvalidVatRate;
use IFRS\Exceptions\MissingMainAccountAmount;
use IFRS\Exceptions\MultipleVatError;
use App\Traits\HasDocIdTrait;
// use App\Traits\EntityScope;

class JournalEntry extends Transaction implements Assignable, Clearable
{
    // use Assigning;
    // use EntityScope;
    use HasExchangeRateTrait;

    /********** */

    use Assigning;
    use Clearing;
    use HasDocIdTrait;
    /**
     * Transaction Number prefix
     *
     * @var string
     */
    const PREFIX = Transaction::JN;
    const DOC_TYPE = 10;


    /**
     * Construct new JournalEntry
     *
     * @param array $attributes
     */
    protected static function nextDocId():int{
        $max = self::where(['transaction_type'=>self::PREFIX,'doc_type'=>self::DOC_TYPE])->max('doc_id');

        return ($max??0)+1;
    }

    public function __construct($attributes = [])
    {
        if (!isset($attributes['credited'])) {
            $attributes['credited'] = true;
        }
        $attributes['transaction_type'] = self::PREFIX;
        $attributes['doc_type'] = self::DOC_TYPE;
        parent::__construct($attributes);
    }

    /**
     * Add LineItem to Transaction LineItems.
     *
     * @param LineItem $lineItem
     */
    public function addLineItem( $lineItem): bool
    {
        if ($this->compound && count($lineItem->getVats()) > 0) {
            throw new MultipleVatError('Compound Journal Entries cannot have Vat');
        }

        $success = parent::addLineItem($lineItem);

        if ($success && $this->compound) {
            parent::addCompoundEntry(['id' => $lineItem->account_id, 'amount' => $lineItem->amount * $lineItem->quantity], $lineItem->credited);
        }
        return $success;
    }

    /**
     * Relate LineItems to Transaction.
     */
    public function save(array $options = []): bool
    {

        if ($this->compound && (is_null($this->main_account_amount) || $this->main_account_amount == 0)) {
            throw new MissingMainAccountAmount();
        }
      //  dd('journal save');
        return parent::save();
    }
}





// class JournalEntry  extends Transaction implements Assignable, Clearable
// {
//     use HasExchangeRateTrait;

//     /********** */

//     use Assigning;
//     use Clearing;
//     use HasDocIdTrait;



//     protected static function nextDocId():int{
//         $max = self::where(['transaction_type'=>self::PREFIX,'doc_type'=>16])->max('doc_id');

//         return ($max??0)+1;
//     }

//     /**
//      * Transaction Number prefix
//      *
//      * @var string
//      */
//     const PREFIX = Transaction::JN;

//     /**
//      * Construct new JournalEntry
//      *
//      * @param array $attributes
//      */
//     public function __construct($attributes = [])
//     {
//         if (!isset($attributes['credited'])) {
//             $attributes['credited'] = true;
//         }
//         $attributes['transaction_type'] = self::PREFIX;
//         $attributes['doc_type'] = 16;

//         parent::__construct($attributes);
//     }
//        /**
//      * Add LineItem to Transaction LineItems.
//      *
//      * @param LineItem $lineItem
//      */
//     public function addLineItem(LineItem $lineItem): bool
//     {
//         if ($this->compound && count($lineItem->getVats()) > 0) {
//             throw new MultipleVatError('Compound Journal Entries cannot have Vat');
//         }

//         $success = parent::addLineItem($lineItem);

//         if ($success && $this->compound) {
//             parent::addCompoundEntry(['id' => $lineItem->account_id, 'amount' => $lineItem->amount * $lineItem->quantity], $lineItem->credited);
//         }
//         return $success;
//     }

//     // /**
//     //  * Relate LineItems to Transaction.
//     //  */
//     public function save(array $options = []): bool
//     {

//         if ($this->compound && (is_null($this->main_account_amount) || $this->main_account_amount == 0)) {
//             throw new MissingMainAccountAmount();
//         }
//         return parent::save();
//     }

//     /*************  */
// }
