<?php

namespace App\Models\Trips;

use App\Models\Accounts\Entity;
use App\Models\Trips\Citys;
use App\Models\Trips\TripBooking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class newTrip extends Model
{
    protected $table='ntrips';

    protected $fillable = [
        // 'company_id',
        'entity_id',
        'departure_city_id',
        'destination_city_id',
        'departure_time',
        'arrival_time',
        'waiting_time',
        'check_in_time',
        'transportation_type',
        'price',
        'currency',
        // 'available_seats',
        'is_active'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'check_in_time' => 'datetime',
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];



    public function entity()
    {
        return $this->belongsTo(Entity::class,'entity_id');
    }

    public function departureCity()
    {
        return $this->belongsTo(Citys::class, 'departure_city_id');
    }

    public function destinationCity()
    {
        return $this->belongsTo(Citys::class, 'destination_city_id');
    }

    // public static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         $model->entity_id = Auth::user()->entity_id;
    //     });
    // }

    public function bookings()
    {
        return $this->hasMany(TripBooking::class);
    }
}
