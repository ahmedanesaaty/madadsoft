<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TblTargatSms extends Model
{
    protected $table = 'tbltargatsms';

    protected $fillable = [
        'entity_id',
        'sms_account_id',
        'all_accounts',
        'transfer_type',        // 1 قبض / 2 توريد (كمبو إلزامي)
        'comparison_type_id',   // الربط بنوع المقارنة
        'amount',               // قيمة مفردة أو "من" في حالة بين
        'amount_max',           // "إلى" في حالة بين
        'currency_id',          // 0 = كافة العملات، أو ID عملة
        'original_party',       // الجهة
        'alternate_party',      // الجهة البديلة
    ];

    protected $casts = [
        'entity_id'          => 'integer',
        'sms_account_id'     => 'integer',
        'all_accounts'       => 'boolean',
        'transfer_type'      => 'integer', // 1 قبض / 2 توريد
        'comparison_type_id' => 'integer',
        'currency_id'        => 'integer', // 0 = كافة العملات
        'amount'             => 'decimal:3',
        'amount_max'         => 'decimal:3',
    ];

    /* العلاقات */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    public function smsAccount(): BelongsTo
    {
        return $this->belongsTo(\App\Models\SmsAccount::class, 'sms_account_id');
    }

    public function comparisonType(): BelongsTo
    {
        return $this->belongsTo(\App\Models\ComparisonType::class, 'comparison_type_id');
    }

    // اسم مختلف لتجنّب التضارب مع أي عمود نصّي اسمه currency
    public function currencyRel(): BelongsTo
    {
        // ملاحظة: لا نضع FK لأن 0 = كافة العملات
        return $this->belongsTo(\App\Models\Currency::class, 'currency_id');
    }

    /* مساعدات */
    public function getIsAllCurrenciesAttribute(): bool
    {
        return (int) $this->currency_id === 0;
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            // كافة الحسابات ⇒ لا نلزم sms_account_id
            if ($m->all_accounts) {
                $m->sms_account_id = null;
            }

            // منطق المبالغ حسب نوع المقارنة
            $code = null;
            if ($m->relationLoaded('comparisonType') && $m->comparisonType) {
                $code = $m->comparisonType->code;
            } elseif ($m->comparison_type_id) {
                $code = \App\Models\ComparisonType::whereKey($m->comparison_type_id)->value('code');
            }

            if ($code === 'between') {
                // تأكيد ترتيب الحدود (من ≤ إلى)
                if (!is_null($m->amount) && !is_null($m->amount_max)
                    && (float)$m->amount > (float)$m->amount_max) {
                    [$m->amount, $m->amount_max] = [$m->amount_max, $m->amount];
                }
            } else {
                // ليس "بين" ⇒ نفرغ الحد الأعلى
                $m->amount_max = null;
            }

            // العملة: 0 = كافة العملات (توحيد التخزين)
            if (is_null($m->currency_id)) {
                $m->currency_id = 0;
            }
        });
    }

    /* وصف عربي لشرط المبلغ */
    public function getAmountRuleLabelAttribute(): string
    {
        $code = $this->relationLoaded('comparisonType')
            ? optional($this->comparisonType)->code
            : ($this->comparison_type_id
                ? \App\Models\ComparisonType::whereKey($this->comparison_type_id)->value('code')
                : null);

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
