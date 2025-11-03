<?php

namespace App\Models\Trips;

use App\Models\Accounts\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripPrice extends Model
{
    use HasFactory;


    protected $table='trip_prices';
    protected $fillable = [
        'departure_city_id',
        'destination_city_id',
        'transportation_type',
        'price',
        'currency',
        'duration_hours',
        'is_active',
        'notes',
        'entity_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_hours' => 'decimal:2',
        'is_active' => 'boolean'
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
}
