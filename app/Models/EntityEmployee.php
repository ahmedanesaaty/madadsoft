<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Accounts\Entity; 

class EntityEmployee extends Model
{
    protected $table = 'entity_employees';

    protected $fillable = [
        'entity_id',
        'employee_name',
        'active',
    ];

    protected $casts = [
        'active'    => 'boolean',
        'id'        => 'integer',   
        'entity_id' => 'integer',
    ];

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
