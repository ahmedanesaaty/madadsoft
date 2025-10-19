<?php

namespace App\Models\clinics;

use App\Models\BaseEntityModel;
use App\Models\Entity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class BookingUser extends BaseEntityModel
{
    // use HasFactory;
    use HasFactory, Notifiable;
    protected $table = 'booking_user_tbl';

    protected $fillable = [
        'pation_name',
        'booktype',
        'clinic_id',
        'is_approved',
        // 'doctor_name',
        // 'rotation',
        'time',
        'date',
        'amount',
        'notes',
        'payment_code',
        'entity_id'
    ];
    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
            // $model->uuid = Auth::user()->entity_id;
           // $model->entitie_id = Auth::user()->entity_id;
        });
    }
    protected $casts = [
        'time' => 'datetime',
        'date' => 'date',
        'amount' => 'decimal:2',
         'is_approved' => 'boolean'
    ];

    public function Clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class, 'clinic_id');
    }


    // public function drclinic(): BelongsTo
    // {
    //     return $this->belongsTo(Clinic::class, 'doctor_name');
    // }
}
