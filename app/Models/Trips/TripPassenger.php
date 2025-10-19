<?php

namespace App\Models\Trips;

use Illuminate\Database\Eloquent\Model;

class TripPassenger extends Model
{

    protected $table = 'trip_passengers';
    protected $fillable = [
        'trip_booking_id',
        'name',
        'passport_number',
        'phone_number',
        'is_primary'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    public function booking()
    {
        return $this->belongsTo(TripBooking::class, 'trip_booking_id');
    }
}
