<?php

namespace App\Models\halls;

use App\Models\BaseEntityModel;
use App\Models\Entity;
use App\Models\halls\Insurance ;
// use App\Models\Insurance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class HallBooking extends BaseEntityModel
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'booking_number',
        'hall_id',
        'booking_type',
        'event_type_id',
        'amount',
        'currency',
        'advance_amount',
        'remaining_amount',
        // 'insurance_amount',
        'insurance_type',
        'notes',
        'customer_name',
        'customer_phone',
        'payment_reference',
        'is_approved',
        'booking_date',
        'entity_id'
    ];

    protected $casts = [
        'booking_date' => 'datetime',
        'is_approved' => 'boolean',
        'amount' => 'decimal:2',
        'advance_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        // 'insurance_amount' => 'decimal:2',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->booking_number = 'BK-' . strtoupper(uniqid());
           // $model->entitie_id = Auth::user()->entity_id;
        });
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }
    public function insurancType(): BelongsTo
    {
        return $this->belongsTo(Insurance::class, 'insurance_type');
    }

    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
}
