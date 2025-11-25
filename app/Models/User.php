<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Accounts\Entity;
use App\Models\Company;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'users';

    // الحقول المسموح تعبئتها
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'security_level',
        'entity_id',
        'user_type',
        'is_active',
        'last_login_at',
        'email_verified_at',
    ];

    // اسم الـ guard المستخدم مع Spatie
    protected $guard_name = 'web';

    /* ---------------------- العلاقات ---------------------- */

    public function entity()
    {
        // الكيان / الشركة المرتبط بالمستخدم
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function company()
    {
        // لو عندك موديل Company منفصل يستخدم نفس entity_id
        return $this->belongsTo(Company::class, 'entity_id');
    }

    /* ---------------------- إخفاء الحقول الحساسة ---------------------- */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ---------------------- التحويلات (Casts) ---------------------- */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'is_active'         => 'boolean',
            'password'          => 'hashed',
        ];
    }

    /* ---------------------- إدارة الأدوار مع team / entity ---------------------- */

    public function userRoles(array $roles, ?int $teamId = null): void
    {
        // حذف كل الأدوار الحالية
        $this->rmRoles();

        // نخزّن entity_id في Pivot للأدوار
        $teamPivot = ['entity_id' => $teamId ?? $this->entity_id];

        $this->roles()->attach($roles, $teamPivot);

        // تنظيف الكاش العلاقي
        $this->unsetRelation('roles');
    }

    protected function rmRoles(): void
    {
        $this->roles()->detach();
        $this->unsetRelation('roles');
    }
}
