<?php

namespace App\Models;

use App\Models\Accounts\Entity;
use App\Enums\SystemModule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EmployeeRole extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_id',
        'name',
        'display_name',
        'description',
        'module',
        'permissions',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class,
            'employee_role_pivot',
            'employee_role_id',
            'employee_id'
        )
        ->withPivot(['assigned_by', 'assigned_at'])
        ->withTimestamps();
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

    public function scopeForModule($query, string|SystemModule $module)
    {
        $moduleValue = $module instanceof SystemModule ? $module->value : $module;
        return $query->where('module', $moduleValue);
    }

    /**
     * Get module as SystemModule enum
     */
    public function getModuleEnum(): ?SystemModule
    {
        try {
            return SystemModule::from($this->module);
        } catch (\ValueError $e) {
            return null;
        }
    }

    /**
     * Get module label
     */
    public function getModuleLabelAttribute(): string
    {
        $enum = $this->getModuleEnum();
        return $enum ? $enum->getLabel() : $this->module;
    }

    /**
     * Check if role has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $permissions = is_string($this->permissions) 
            ? json_decode($this->permissions, true) 
            : $this->permissions;

        return isset($permissions[$permission]) && $permissions[$permission] === true;
    }

    /**
     * Get all active permissions
     */
    public function getActivePermissions(): array
    {
        $permissions = is_string($this->permissions) 
            ? json_decode($this->permissions, true) 
            : $this->permissions;

        return array_keys(array_filter($permissions ?? [], fn($value) => $value === true));
    }

    /**
     * Get permissions summary (for display)
     */
    public function getPermissionsSummaryAttribute(): string
    {
        $active = $this->getActivePermissions();
        
        $labels = [
            'view' => 'عرض',
            'create' => 'إضافة',
            'edit' => 'تعديل',
            'delete' => 'حذف',
        ];

        return collect($active)
            ->map(fn($perm) => $labels[$perm] ?? $perm)
            ->join(' - ');
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Ensure permissions structure is correct
        static::creating(function ($role) {
            if (empty($role->permissions)) {
                $role->permissions = [
                    'view' => false,
                    'create' => false,
                    'edit' => false,
                    'delete' => false,
                ];
            }
        });
    }
}

