<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;
use App\Models\EntityEmployee;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsTransfer extends BaseEntityModel
{
    // ========================= الثوابت =========================
    public const TYPE_RECEIPT = 1; // قبض
    public const TYPE_DEPOSIT = 2; // توريد

    public const MSG_WHATSAPP = 1; // واتساب
    public const MSG_ANDROID  = 2; // أندرويد
    public const MSG_WINDOWS  = 3; // ويندوز

    public const STATUS_PENDING  = 0; // لم يتم مراجعته
    public const STATUS_REVIEWED = 1; // تمت مراجعته
    public const STATUS_REJECTED = 2; // مرفوض

    // ========================= الإعدادات الأساسية =========================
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
        'robot_result_message',
        'status',
        'transfer_type',
        'reference_number',
        'message_type',
        'employee_id',
        // ✅ الحقول الجديدة
        'commission_deducted',
        'commission_amount',
        'chat_id',
        'quoted_id',
        'reply_enabled', // 👈 جديد
    ];

    protected $casts = [
        'amount'             => 'decimal:3',
        'status'             => 'integer',
        'transfer_type'      => 'integer',
        'message_type'       => 'integer',
        'employee_id'        => 'integer',
        'commission_deducted'=> 'boolean',
        'commission_amount'  => 'decimal:3',
        'chat_id'            => 'string',
        'quoted_id'          => 'string',
        'reply_enabled'      => 'boolean', // 👈 جديد
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    // قيم افتراضية آمنة
    protected $attributes = [
        'commission_deducted' => 0,
        'commission_amount'   => 0,
        'reply_enabled'       => 0, // 👈 جديد
    ];

    protected $appends = [
        'transfer_type_name',
        'message_type_name',
        'status_name',
    ];

    // ========================= العلاقات =========================

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Whatsapp\Contact::class, 'from_contact', 'mobile')
            ->where('entity_id', $this->entity_id);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(EntityEmployee::class, 'employee_id', 'id');
    }

    // ========================= Accessors =========================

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

    public function getStatusNameAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_REVIEWED => 'تمت مراجعته',
            self::STATUS_REJECTED => 'مرفوض',
            default               => 'لم يتم مراجعته',
        };
    }

    // ========================= سكوب اختياري =========================

    public function scopeSearchOrg($query, string $term)
    {
        return $query->whereFullText('org_msg', $term);
    }
}
