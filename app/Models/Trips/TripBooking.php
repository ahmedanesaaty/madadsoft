<?php

namespace App\Models\Trips;

use App\Models\Accounts\Entity;
use App\Models\Trips\newTrip;
use App\Models\Trips\TripPassenger;
use App\Models\wallet\CustomerWallet;
use Illuminate\Database\Eloquent\Model;

class TripBooking extends Model
{
    protected $table='trip_booking';
    protected $fillable = [
        'trip_id',
        'user_id',
        'entity_id',
        'booking_number',
        'passenger_name',
        'passport_number',
        'phone_number',
        'status',
        'total_price',
        'currency',
        'pass_photo',
        'birth_date',
        'transfer_photo'
    ];
    public function entity()
    {
        return $this->belongsTo(Entity::class,'entity_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->booking_number = 'BK-' . strtoupper(uniqid());
        });
    }

    // public function trip()
    // {
    //     return $this->belongsTo(Trip::class);
    // }

    public function trip()
    {
        return $this->belongsTo(newTrip::class,'trip_id');
    }

    public function user()
    {
        return $this->belongsTo(CustomerWallet::class,'user_id');
    }

    public function passengers()
    {
        return $this->hasMany(TripPassenger::class);
    }
}
