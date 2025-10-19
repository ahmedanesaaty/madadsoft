<?php

namespace App\Models\recharge;
// use App\Models\Currency as ModelsCurrency;

use App\Models\Account;
use App\Models\BaseEntityModel;
// use App\Models\Entity;
use IFRS\Models\Currency;
use IFRS\Models\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

// class YM_bill_ballance_table extends Model
class YM_bill_ballance_table extends BaseEntityModel
{
    use HasFactory;
    protected $table='_operation_bill_ballanc';
    protected $guarded=[];

    public function account()
    {
        return $this->belongsTo(Account::class, 'Account_id');
    }
    // public function currency(): BelongsTo{
    //     return $this->belongsTo(Currency::class);
    // }
    // protected $fillable = [
    //     'Op_type',
    //     'Op_resultCode',
    //     'Op_resultDesc',
    //     'mobile',
    //     'amount',
    //     'Op_sequenceId',
    //     'price',
    //     'Op_transid',
    //     'Op_ref_id',
    // ];

    public function entity(): BelongsTo{
        return $this->belongsTo(Entity::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->entity_id = Auth::user()->entity_id;
        });
    }

}
