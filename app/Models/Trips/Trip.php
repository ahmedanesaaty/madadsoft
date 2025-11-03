<?php

namespace App\Models\Trips;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $table='trips';
    protected $fillable = [
        'company_id',
        'title',
        'description',
        'departure_location',
        'destination_location',
        'transportation_type',
        'price',
        'available_seats',
        'departure_time',
        'arrival_time'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }
}
