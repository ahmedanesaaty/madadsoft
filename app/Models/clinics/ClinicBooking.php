<?php

namespace App\Models\clinics;

use App\Models\BaseEntityModel;
use App\Models\z;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class ClinicBooking extends BaseEntityModel
{
    use HasFactory;
    // $table->time('shift2_frometime')->nullable();
    // $table->time('shift2_totime')->nullable();
    // $table->string('weekend_days')->nullable();
    // $table->boolean('has_shift_2');
    protected $table = 'cln_Booking_tbl';

    protected $fillable = [
        'clinic_id',
        'BookNumber',
        // 'rotation',
        'fromtime',
        'to_time',
        'shift2_frometime',
        'shift2_totime',
        'amount',
        'rebate_amount',
        'notes',
        'has_shift_2',
        'weekend_days',
        'entitie_id'
    ];
    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
            // $model->uuid = Auth::user()->entity_id;
           // $model->entitie_id = Auth::user()->entity_id;
            $model->BookNumber = 'BK-' . strtoupper(uniqid());

        });
    }
    protected $casts = [
        'fromtime' => 'datetime',
        'to_time' => 'datetime',
        'amount' => 'decimal:2',
        'rebate_amount' => 'decimal:2',
        'has_shift_2' => 'boolean',
        'weekend_days' => 'array',
    ];


    public function Clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class, 'clinic_id');
    }
    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
    // >default('BK-' . strtoupper(uniqid())),
}
