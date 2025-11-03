<?php

namespace App\Models\Trips;

use App\Models\Accounts\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citys extends Model
{

    use HasFactory;
    protected $table='citiys';

    protected $fillable = [
        'name',
        'country',
        // 'latitude',
        // 'longitude',
        'is_active',
        'description',
        'image_url',
        'entity_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        // 'latitude' => 'decimal:8',
        // 'longitude' => 'decimal:8'
    ];

    public function departureTrips()
    {
        return $this->hasMany(TripPrice::class, 'departure_city_id');
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function destinationTrips()
    {
        return $this->hasMany(TripPrice::class, 'destination_city_id');
    }
}
