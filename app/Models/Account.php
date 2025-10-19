<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasTenants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use TomatoPHP\FilamentSaasPanel\Traits\InteractsWithTenant;
use TomatoPHP\FilamentAlerts\Traits\InteractsWithNotifications;
use Laravelcm\Subscriptions\Traits\HasPlanSubscriptions;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Accounts\Entity;
use Illuminate\Support\Facades\Auth;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;


/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $loginBy
 * @property string $type
 * @property string $address
 * @property string $password
 * @property string $otp_code
 * @property string $otp_activated_at
 * @property string $last_login
 * @property string $agent
 * @property string $host
 * @property int $attempts
 * @property bool $login
 * @property bool $activated
 * @property bool $blocked
 * @property string $deleted_at
 * @property string $created_at
 * @property string $updated_at
 */

use Laravel\Sanctum\HasApiTokens;

class Account extends Authenticatable implements FilamentUser, HasAvatar, HasMedia, HasTenants, HasDefaultTenant
{
    use HasRoles;
    use InteractsWithMedia;
    use InteractsWithTenant;
    use Notifiable;
    use SoftDeletes;
    use InteractsWithNotifications;
    //use HasPlanSubscriptions;
    use HasApiTokens;
    /**
     * @var array
     */
    protected $fillable = [
        'email',
        'phone',
        'parent_id',
        'type',
        'name',
        'username',
        'loginBy',
        'address',
        'password',
        'otp_code',
        'otp_activated_at',
        'last_login',
        'agent',
        'host',
        'is_login',
        'is_active',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_login' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at',
        'otp_activated_at',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
        'otp_activated_at',
        'host',
        'agent',
    ];

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('avatar') ?? null;
    }
    public function entity()
    {
        if ($this->entity_id)
            return $this->belongsTo(Entity::class);
        else
            return $this->currentTeam();
    }
    // public function entity()
    // {

    // }

    public static function boot(): void
    {
        parent::boot();

      
        static::created(function ($record) {

            if (Auth::guard('accounts')->check() && $record->entity_id != null) {
                $user = Auth::guard('accounts')->user();

                $team = $user->currentTeam;
                $record->switchTeam($team);
                $record->current_team_id = $team->id;
                $record->save();
                // $record->teams()->attach([$team->id]);

                //    dd($team,"assigned");
            }
        });
    }

    public function getDefaultTenant(Panel $panel): ?Model
    {
        return $this->currentTeam;
    }
    // تم إزالة نظام الصلاحيات المعقد واستخدام نظام الترخيص البسيط
}
