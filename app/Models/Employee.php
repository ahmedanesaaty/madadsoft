<?php

namespace App\Models;

use App\Models\Accounts\Entity;
use App\Enums\SystemModule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Employee extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'entity_id',
        'name',
        'username',
        'email',
        'password',
        'is_active',
        'notes',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    /**
     * Hash password automatically
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::needsRehash($value) ? Hash::make($value) : $value;
    }

    /**
     * Relationships
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            EmployeeRole::class,
            'employee_role_pivot',
            'employee_id',
            'employee_role_id'
        )
        ->withPivot(['assigned_by', 'assigned_at'])
        ->withTimestamps();
    }

    public function activities(): HasMany
    {
        // Activity log relationship - requires spatie/laravel-activitylog package
        return $this->hasMany('Spatie\Activitylog\Models\Activity', 'employee_id');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    /**
     * Check if employee has permission for a specific action and module
     */
    public function hasPermission(string $permission, string|SystemModule $module): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $moduleValue = $module instanceof SystemModule ? $module->value : $module;

        // Check if entity has access to this module
        if (!$this->entity->hasModuleAccess(SystemModule::from($moduleValue))) {
            return false;
        }

        // Check if employee has a role with this permission
        return $this->roles()
            ->where('module', $moduleValue)
            ->where('is_active', true)
            ->get()
            ->contains(function ($role) use ($permission) {
                $permissions = is_string($role->permissions) 
                    ? json_decode($role->permissions, true) 
                    : $role->permissions;
                return isset($permissions[$permission]) && $permissions[$permission] === true;
            });
    }

    /**
     * Check if employee has any role for a specific module
     */
    public function hasRoleForModule(string|SystemModule $module): bool
    {
        $moduleValue = $module instanceof SystemModule ? $module->value : $module;

        return $this->roles()
            ->where('module', $moduleValue)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get all modules the employee has access to
     */
    public function getAccessibleModules(): array
    {
        return $this->roles()
            ->where('is_active', true)
            ->pluck('module')
            ->unique()
            ->filter(function ($module) {
                return $this->entity->hasModuleAccess(SystemModule::from($module));
            })
            ->values()
            ->toArray();
    }

    /**
     * Log employee activity
     */
    public function logActivity(string $description, $subject = null, array $properties = []): void
    {
        $properties = array_merge([
            'entity_id' => $this->entity_id,
            'employee_id' => $this->id,
            'employee_name' => $this->name,
            'employee_username' => $this->username,
        ], $properties);

        // Simple activity logging without spatie package
        // Will be enhanced when package is installed
        \Log::info($description, $properties);
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Log when employee logs in
        static::retrieved(function ($employee) {
            if (auth('employees')->check() && auth('employees')->id() === $employee->id) {
                // Update last login only once per session
                if (!session()->has('employee_login_logged_' . $employee->id)) {
                    $employee->update(['last_login_at' => now()]);
                    session()->put('employee_login_logged_' . $employee->id, true);
                }
            }
        });
    }
}

