<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseRequest extends Model
{
    protected $fillable = [
        'account_id',
        'device_uid',
        'device_name',
        'hardware_serial',
        'machine_id',
        'status',      // pending | approved | denied
        'admin_note',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        // لا starts_at ولا ends_at هنا (في DeviceLicense فقط)
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    protected static function booted(): void
    {
        static::saving(function (LicenseRequest $request) {
            if (! in_array($request->status, ['pending','approved','denied'], true)) {
                throw new \RuntimeException('Invalid status on LicenseRequest. Allowed: pending, approved, denied.');
            }
        });
    }
}
