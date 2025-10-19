<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use IFRS\Interfaces\Segregatable;
use IFRS\Models\Transaction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Transfer;
use App\Traits\HasUserId;
use Spatie\ModelStates\HasStates;
use App\Models\States\TransferState;
use App\Traits\EntityScopeTrait;
use App\Transactions\journalEntry;
use App\Traits\Owner\ShowOtherUserRecordsTrait;
class InTransfer extends BaseModel
{
    use HasStates;

    use Transfer;
    use HasUserId;
    use EntityScopeTrait;
    use ShowOtherUserRecordsTrait;
   
    protected $appends = ['doc_type'];
    public function getDocTypeAttribute(){return 1;}

    protected $table="in_transfers";
    protected $fillable = ['express','amount','currency_id','transaction_id','entity_id','account_id',
                            'sender_name','sender_mobile',
                            'receipt_name','receipt_mobile',
                            'transfer_type','transfer_date',
                            'com','com_currency_id',
                            'puspose_id','user_id',
                            'note','state',
                            'target_id','docId','ref_doc',

                        ];

    protected $casts = [
                         'state' => TransferState::class,
                        ];

                    
    public function entity(): BelongsTo{
        return $this->belongsTo(Entity::class);
    }
public function account(): BelongsTo{
    return $this->belongsTo(Account::class);
}

public function target(): BelongsTo{
    return $this->belongsTo(Target::class);
}

public function purpose(): BelongsTo{
    return $this->belongsTo(Purpose::class);
}
public function user(): BelongsTo{
    return $this->belongsTo(User::class);
}
public function transaction(): BelongsTo{
    return $this->belongsTo(Transaction::class);
}
public function currency(): BelongsTo{
    return $this->belongsTo(Currency::class);
}
// public function com_currency(): BelongsTo{
//     return $this->belongsTo(Currency::class);


// }

public function comCurrency()
{
    return $this->hasOne(Currency::class, 'id', 'com_currency_id');
}


    // protected  function generate_express() {
    //     $number = mt_rand(1000000000, 9999999999); // Generate a random 10-digit number
    //     $sum = 0;
    //     for ($i = 2; $i <= 11; $i++) { // Calculate the checksum digit
    //         $digit = substr($number, 11 - $i, 1);
    //         $sum += $digit * $i;
    //     }
    //     $checksum = ($sum % 11) == 10 ? '0' : ($sum % 11); // If the checksum is 10, replace it with 0
    //     return substr($number, 0, 9) . $checksum; // Return the number with the checksum digit appended
    // }
}
