<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Accounts\Entity;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\ComparisonType;
use App\Models\Currency;

class TblTargat extends Model
{
    protected $table = 'tbltargat';

    protected $fillable = [
        'entity_id',
        'operation_type',
        'comparison_type_id',   // الربط بنوع المقارنة
        'amount',               // قيمة مفردة أو "من" في حالة بين
        'amount_max',           // "إلى" في حالة بين
        'wa_group_id',
        'targatname',
        'all_accounts',
        'all_currencies',
        'currency_id',          // المفتاح للأصناف من جدول currencies
        'currency',             // نص قديم (إن وُجد)
        'original_party',
        'alternate_party',
    ];

    protected $casts = [
        'all_accounts'   => 'boolean',
        'all_currencies' => 'boolean',
        'amount'         => 'decimal:3',
        'amount_max'     => 'decimal:3',
        'currency_id'    => 'integer',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function waGroup(): BelongsTo
    {
        return $this->belongsTo(WhatsGroupLink::class, 'wa_group_id');
    }

    public function comparisonType(): BelongsTo
    {
        return $this->belongsTo(ComparisonType::class, 'comparison_type_id');
    }

    // ✅ أعِد تسمية العلاقة لتفادي التضارب مع عمود "currency"
    public function currencyRel(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            // كافة المجموعات ➜ لا اسم حساب نصي
            if ($m->all_accounts) {
                $m->targatname = null;
            }

            // كافة العملات ➜ نفرغ الربط والنص
            if ($m->all_currencies) {
                $m->currency_id = null;
                $m->currency    = null;
            } else {
                // عند وجود currency_id نلغي النص القديم لتفادي الالتباس
                if (!empty($m->currency_id)) {
                    $m->currency = null;
                }
            }

            // منطق المبالغ حسب نوع المقارنة
            $code = null;
            if ($m->relationLoaded('comparisonType') && $m->comparisonType) {
                $code = $m->comparisonType->code;
            } elseif ($m->comparison_type_id) {
                $code = ComparisonType::whereKey($m->comparison_type_id)->value('code');
            }

            if ($code === 'between') {
                if (!is_null($m->amount) && !is_null($m->amount_max) && (float)$m->amount > (float)$m->amount_max) {
                    [$m->amount, $m->amount_max] = [$m->amount_max, $m->amount];
                }
            } else {
                $m->amount_max = null;
            }
        });
    }

    public function getAmountRuleLabelAttribute(): string
    {
        $code = $this->relationLoaded('comparisonType')
            ? optional($this->comparisonType)->code
            : ($this->comparison_type_id ? ComparisonType::whereKey($this->comparison_type_id)->value('code') : null);

        $fmt = fn ($v) => is_null($v) ? '-' : number_format((float) $v, 3);

        return match ($code) {
            'gt'      => 'أكبر من ' . $fmt($this->amount),
            'lt'      => 'أصغر من ' . $fmt($this->amount),
            'eq'      => 'يساوي '   . $fmt($this->amount),
            'between' => 'بين '     . $fmt($this->amount) . ' و ' . $fmt($this->amount_max),
            default   => '-',
        };
    }
}
