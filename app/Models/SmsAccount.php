<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\TblAccount;

class SmsAccount extends Model
{
    protected $table = 'sms_accounts';

    protected $fillable = [
        'entity_id',
        'account_id',
        'phone_number',
        'account_name',
        'active',
        'note',
        'transfer_type',
        'currency_id',
        'target_name',
    ];

    protected $casts = [
        'entity_id'     => 'integer',
        'account_id'    => 'integer',
        'active'        => 'boolean', // 1 مفعل / 0 غير مفعل
        'transfer_type' => 'integer', // 1 قبض / 2 توريد
        'currency_id'   => 'integer',
    ];

    // 👈 هذا يخلي JSON يضمّن currency_name تلقائياً
    protected $appends = ['currency_name'];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    // ربط العملة (إذا كانت 0 يعني كافة العملات)
    public function currency(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }

    // ربط الحساب من جدول tbl_accounts
    public function account(): BelongsTo
    {
        return $this->belongsTo(TblAccount::class, 'account_id');
    }

    // مساعد بسيط لمعرفة إن كانت كافة العملات
    public function getIsAllCurrenciesAttribute(): bool
    {
        return (int) $this->currency_id === 0;
    }

    // 👈 حقل currency_name اللى يطلع في JSON
    public function getCurrencyNameAttribute(): ?string
    {
        // لا توجد عملة محددة
        if ($this->currency_id === null) {
            return null;
        }

        // 0 = كافة العملات
        if ((int) $this->currency_id === 0) {
            return 'كافة العملات';
        }

        // نتأكد أن العلاقة محمّلة لتفادي N+1
        if (! $this->relationLoaded('currency')) {
            $this->load('currency:id,currencie_name');
        }

        return optional($this->currency)->currencie_name;
    }
}
