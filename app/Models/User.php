<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Auth;
use App\Models\Accounts\Entity;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $table = 'users';
protected $fillable = [
  'name','username','password','security_level','entity_id','user_type','is_active','last_login_at'
];

    protected $guard_name = 'web';

    public function entity()
    {
        // لو موديل Entity هو شركاتك وفروعك
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function company()
    {
        // لو عندك موديل Company منفصل يرث من Entity
        return $this->belongsTo(Company::class, 'entity_id');
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }


    public function userRoles(array $roles, ?int $teamId = null): void
    {
        $this->rmRoles();

        $teamPivot = ['entity_id' => $teamId ?? $this->entity_id]; // ✅ لا تستخدم company_id أبداً هنا
        $this->roles()->attach($roles, $teamPivot);

        $this->unsetRelation('roles');
    }

    protected function rmRoles(): void
    {
        $this->roles()->detach();
        $this->unsetRelation('roles');
    }
}
