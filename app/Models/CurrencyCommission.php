<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Accounts\Entity;
use App\Models\Whatsapp\WhatsGroupLink;
use Illuminate\Validation\ValidationException;

class CurrencyCommission extends Model
{
    protected $table = 'currency_commissions';

    protected $fillable = [
        'entity_id',
        'transfer_type',       // 0=كافة الأنواع، 1=قبض، 2=توريد
        'all_currencies',      // bool
        'currency_id',         // 0 = كافة العملات
        'amount_min',
        'amount_max',
        'commission_amount',
        'is_active',
        'all_groups',          // bool
        'group_id',            // 0 = كافة المجموعات
    ];

    protected $casts = [
        'all_currencies'    => 'boolean',
        'is_active'         => 'boolean',
        'all_groups'        => 'boolean',
        'amount_min'        => 'decimal:3',
        'amount_max'        => 'decimal:3',
        'commission_amount' => 'decimal:3',
        'currency_id'       => 'integer',
        'group_id'          => 'integer',
        'transfer_type'     => 'integer',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function currencyRel(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function groupRel(): BelongsTo
    {
        return $this->belongsTo(WhatsGroupLink::class, 'group_id');
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            // “كافة العملات” ⇒ currency_id = 0
            if ($m->all_currencies) {
                $m->currency_id = 0;
            }

            // “كافة المجموعات” ⇒ group_id = 0 و transfer_type = 0
            if ($m->all_groups) {
                $m->group_id = 0;
                $m->transfer_type = 0;
            } else {
                // إن لم تكن كافة المجموعات يجب تحديد مجموعة صحيحة
                if ((int)$m->group_id <= 0) {
                    throw ValidationException::withMessages(['group_id' => 'اختر مجموعة.']);
                }
            }

            // ترتيب الحدود إذا انعكست
            if (!is_null($m->amount_min) && !is_null($m->amount_max) && (float)$m->amount_min > (float)$m->amount_max) {
                [$m->amount_min, $m->amount_max] = [$m->amount_max, $m->amount_min];
            }
        });
    }

    public function getTransferTypeLabelAttribute(): string
    {
        return match ((int)$this->transfer_type) {
            0 => '— كافة الأنواع —',
            1 => 'قبض',
            2 => 'توريد',
            default => '-',
        };
    }

    public function getAmountRangeLabelAttribute(): string
    {
        $fmt = fn ($v) => is_null($v) ? '-' : number_format((float)$v, 3);
        return $fmt($this->amount_min) . ' → ' . $fmt($this->amount_max);
    }

    public function getGroupLabelAttribute(): string
    {
        if ((int)$this->group_id === 0) return '— كافة المجموعات —';
        return $this->groupRel?->display_name
            ?? $this->groupRel?->group_name
            ?? '-';
    }
}
