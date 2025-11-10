<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsAccount extends Model
{
    protected $table = 'sms_accounts';

    protected $fillable = [
        'entity_id',
        'phone_number',
        'account_name',
        'active',
        'note',
        'transfer_type',
        'currency_id',  // جديد
        'target_name',  // جديد
    ];

    protected $casts = [
        'entity_id'     => 'integer',
        'active'        => 'boolean', // 1 مفعل / 0 غير مفعل
        'transfer_type' => 'integer', // 1 قبض / 2 توريد
        'currency_id'   => 'integer', // جديد
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    // ربط العملة (إذا كانت 0 يعني كافة العملات)
    public function currency(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }

    // مساعد بسيط لمعرفة إن كانت كافة العملات
    public function getIsAllCurrenciesAttribute(): bool
    {
        return (int) $this->currency_id === 0;
    }
}
