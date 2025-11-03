<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// لو تستخدم Spatie
use Spatie\Permission\Traits\HasRoles;

class BranchAdmin extends Authenticatable
{
    use Notifiable;
    use HasRoles; // إن كنت مركّب spatie/permission

    protected $guard_name = 'accounts'; // مهم للـ Spatie داخل لوحة app

    protected $fillable = [
        'name',
        'username',
        'password',
        'email',          // اختياري
        'active',
        'entity_id',
        'whatsapp_phone',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'active' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    public function entity()
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }
}
