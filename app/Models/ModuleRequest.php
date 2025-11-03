<?php

namespace App\Models;

use App\Enums\SystemModule;
use App\Models\Accounts\Entity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ModuleRequest extends Model
{
    protected $fillable = [
        'entity_id',
        'module',
        'status',
        'reason',
        'admin_notes',
        'starts_at',
        'expires_at',
        'approved_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function getModuleAttribute($value)
    {
        return SystemModule::from($value);
    }

    public function setModuleAttribute($value)
    {
        $this->attributes['module'] = $value instanceof SystemModule ? $value->value : $value;
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActive($query)
    {
        $now = now();
        return $query->where('status', 'approved')
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            });
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        $now = now();
        
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->lt($now)) {
            return false;
        }

        return true;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'قيد المراجعة',
            'approved' => 'مقبول',
            'denied' => 'مرفوض',
            default => $this->status,
        };
    }

    public function getRemainingDaysAttribute(): ?int
    {
        if (!$this->expires_at || $this->status !== 'approved') {
            return null;
        }

        $now = now();
        if ($this->expires_at->lt($now)) {
            return 0;
        }

        return $now->diffInDays($this->expires_at);
    }
}
