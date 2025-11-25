<?php
// app/Models/TblCurrencySms.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TblCurrencySms extends Model
{
    protected $table = 'tblcurrency_sms';

    protected $fillable = [
        'entity_id',
        'transfer_type',        // 1 قبض / 2 توريد
        'all_currencies',       // bool
        'currency_id',          // 0 = كافة العملات
        'amount_min',
        'amount_max',
        'commission_amount',
        'is_active',            // افتراضي true
        'all_accounts',         // bool
        'sms_account_id',       // 0 = كافة الحسابات
    ];

    protected $casts = [
        'entity_id'         => 'integer',
        'transfer_type'     => 'integer',
        'all_currencies'    => 'boolean',
        'currency_id'       => 'integer',
        'amount_min'        => 'decimal:3',
        'amount_max'        => 'decimal:3',
        'commission_amount' => 'decimal:3',
        'is_active'         => 'boolean',
        'all_accounts'      => 'boolean',
        'sms_account_id'    => 'integer',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    public function currencyRel(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }

    public function smsAccount(): BelongsTo
    {
        // ✅ الآن مربوط بجدول الحسابات tbl_accounts
        return $this->belongsTo(\App\Models\TblAccount::class, 'sms_account_id');
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            // كافة العملات ⇒ currency_id = 0
            if ($m->all_currencies) {
                $m->currency_id = 0;
            }

            // ترتيب الحدود إذا انعكست
            if (!is_null($m->amount_min) && !is_null($m->amount_max) && (float)$m->amount_min > (float)$m->amount_max) {
                [$m->amount_min, $m->amount_max] = [$m->amount_max, $m->amount_min];
            }

            // عند اختيار "كافة الحسابات" نجعل sms_account_id = 0
            if ($m->all_accounts) {
                $m->sms_account_id = 0;
            }
        });
    }

    // ملصقات العرض
    public function getTransferTypeLabelAttribute(): string
    {
        return match ((int)$this->transfer_type) {
            1 => 'قبض',
            2 => 'توريد',
            default => 'غير محدد',
        };
    }

    public function getAmountRangeLabelAttribute(): string
    {
        $fmt = fn ($v) => is_null($v) ? '-' : number_format((float)$v, 3);
        return $fmt($this->amount_min) . ' → ' . $fmt($this->amount_max);
    }

    public function getAccountLabelAttribute(): string
    {
        if ((bool)$this->all_accounts || (int)$this->sms_account_id === 0 || is_null($this->sms_account_id)) {
            return '— كافة الحسابات —';
        }
        return $this->smsAccount?->account_name ?? '-';
    }
}
