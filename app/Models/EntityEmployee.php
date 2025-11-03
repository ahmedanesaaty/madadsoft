<?php

namespace App\Models;

use App\Models\Accounts\Entity;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class EntityEmployee extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'entity_employees';

    protected $fillable = [
        'entity_id',
        'employee_name',
        'password',   // سيتم تخزينها مشفرة تلقائياً
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'active'    => 'boolean',
        'id'        => 'integer',
        'entity_id' => 'integer',
        'password'  => 'hashed', // Laravel سيعمل bcrypt تلقائياً
    ];

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
