<?php

namespace App\Models\recharge;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aden_net extends Model
{
    use HasFactory;

    protected $table = 'aden_net';

    protected $fillable = [
        'name',
        'data_gb',
        'price',
        'entity_id'
    ];
}
