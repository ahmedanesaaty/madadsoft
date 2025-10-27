<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;
use App\Models\EntityEmployee; // ✅ للربط مع الموظف
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsTransfer extends BaseEntityModel
{
    public const TYPE_RECEIPT = 1; // قبض
    public const TYPE_DEPOSIT = 2; // توريد

    public const MSG_WHATSAPP = 1; // واتساب
    public const MSG_ANDROID  = 2; // أندرويد
    public const MSG_WINDOWS  = 3; // ويندوز

    protected $table = 'whats_transfers';

    protected $fillable = [
        'entity_id',
        'from_contact',
        'whats_account',
        'amount',
        'rec_name',
        'rec_mobile',
        'sender_name',
        'sender_mobile',
        'alt_target',
        'target',
        'currency',
        'city',
        'note',
        'org_msg',
        'robot_result_message', // ✅ سبب الرفض (نص مفتوح)
        'status',
        'transfer_type',
        'reference_number',
        'message_type',
        'employee_id', // ✅ جديد: يحفظ ID الموظف الذي سجّل الحوالة
    ];

    protected $casts = [
        'amount'        => 'integer',
        'status'        => 'integer', // ← مهم جداً: لقبول 0/1/2
        'transfer_type' => 'integer',
        'message_type'  => 'integer',
        'employee_id'   => 'integer', // ✅ جديد
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    /**
     * يضمن حفظ المبلغ كعدد صحيح حتى لو وصلت كسور أو نص فيه نقاط/فواصل
     */
    public function setAmountAttribute($value): void
    {
        $num = preg_replace('/[^\d\-]/', '', (string) $value);
        $this->attributes['amount'] = (int) $num;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'from_contact', 'mobile')
            ->where('entity_id', $this->entity_id);
    }

    /** الموظف الذي سجّل الحوالة */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(EntityEmployee::class, 'employee_id');
    }

    public function getTransferTypeNameAttribute(): string
    {
        return match ((int) $this->transfer_type) {
            self::TYPE_DEPOSIT => 'توريد',
            default            => 'قبض',
        };
    }

    public function getMessageTypeNameAttribute(): ?string
    {
        return match ((int) $this->message_type) {
            self::MSG_WHATSAPP => 'واتساب',
            self::MSG_ANDROID  => 'أندرويد',
            self::MSG_WINDOWS  => 'ويندوز',
            default            => null,
        };
    }

    public function scopeSearchOrg($query, string $term)
    {
        return $query->whereFullText('org_msg', $term);
    }
}
