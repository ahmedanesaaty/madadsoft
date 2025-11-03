<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsGroupLink extends BaseEntityModel
{
    protected $table = 'wa_groups';

    protected $fillable = [
        'entity_id',
        'session_name',
        'group_jid',
        'group_name',
        'display_name',
        'account_name',
        'country_dial',
        'account_msisdn',
        'transfer_type',
        'currency_id',   // 👈 المفتاح الأجنبي للعملة
        'currency',      // 👈 نص قديم (اختياري للبيانات السابقة)
        'entity_name',
        'allow_in_group',
        'active',
        // 👇 إضافات الربط بالموظفين
        'all_users',     // عند التفعيل يتم تجاهل employee_id
        'employee_id',   // موظف محدّد مرتبط بالمجموعة
    ];

    protected $casts = [
        'allow_in_group' => 'boolean',
        'active'         => 'boolean',
        'transfer_type'  => 'integer',
        'all_users'      => 'boolean', // 👈 كاست للعمود الجديد
    ];

    // لضبط نص العملة (ينظّف المسافات)
    public function setCurrencyAttribute($value): void
    {
        $this->attributes['currency'] = is_null($value) ? null : trim((string) $value);
    }

    // علاقة العملة (نسميها currencyRef حتى لا تتصادم مع عمود currency النصّي)
    public function currencyRef(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }

    // 👇 علاقة الموظف المرتبط بالمجموعة (اختياري)
    public function employee(): BelongsTo
    {
        return $this->belongsTo(\App\Models\EntityEmployee::class, 'employee_id');
    }
}
