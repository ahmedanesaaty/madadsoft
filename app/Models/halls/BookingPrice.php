<?php

namespace App\Models\halls;

use App\Models\Accounts\Entity;
use App\Models\BaseEntityModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class BookingPrice extends BaseEntityModel
{
    use HasFactory;

    protected $table = 'booking_price';

    protected $fillable = [
        'Date',
        'hall_id',
        'to_date',
        'amount',
        'rebate',
        'amountAfterRebate',
        'notes',
        'currency',
        'book_type',
        'entity_id'
    ];

    protected $casts = [
        'Date' => 'datetime',
        'to_date' => 'datetime',
        'amount' => 'decimal:2',
        'rebate' => 'decimal:2',
        'amountAfterRebate' => 'decimal:2',
    ];

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    // public function entity(): BelongsTo
    // {
    //     return $this->belongsTo(Entity::class,'entitie_id','id');
    // }

    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
         //   $model->entitie_id = Auth::user()->entity_id;
        });
    }
}
