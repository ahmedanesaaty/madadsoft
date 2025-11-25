<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class DeviceLicense extends Model
{
    protected $table = 'device_licenses';

    protected $fillable = [
        'account_id',
        'employee_id',    // ربط الترخيص بموظف (اختياري)
        'device_uid',
        'device_name',
        'hardware_serial',
        'machine_id',
        'status',         // active | inactive
        'starts_at',
        'ends_at',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(\App\Models\Account::class, 'account_id');
    }

    public function employee()
    {
        return $this->belongsTo(\App\Models\EntityEmployee::class, 'employee_id');
    }

    // Scopes
    public function scopeForAccount(Builder $q, int $accountId): Builder
    {
        return $q->where('account_id', $accountId);
    }

    public function scopeForUid(Builder $q, string $uid): Builder
    {
        return $q->whereRaw('UPPER(device_uid) = UPPER(?)', [trim($uid)]);
    }

    public function scopeActiveNow(Builder $q): Builder
    {
        $now = now()->seconds(0);

        return $q->where('status', 'active')
            ->where(fn ($w) => $w->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($w) => $w->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public static function activeFor(int $accountId, string $uid): Builder
    {
        return static::query()->forAccount($accountId)->forUid($uid)->activeNow();
    }
}
