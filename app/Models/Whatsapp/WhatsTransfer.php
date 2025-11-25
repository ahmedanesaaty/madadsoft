<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;
use App\Models\EntityEmployee;
use App\Models\SmsMessage;
use App\Models\TblAccount; // ✅ مهم: استيراد جدول الحسابات
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
        'from_account_id',      // ✅ ربط الحساب (FK → tbl_accounts.id)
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
        'amount'              => 'decimal:3',
        'status'              => 'integer',
        'transfer_type'       => 'integer',
        'message_type'        => 'integer',
        'employee_id'         => 'integer',
        'from_account_id'     => 'integer',   // ✅ مهم
        'commission_deducted' => 'boolean',
        'commission_amount'   => 'decimal:3',
        'chat_id'             => 'string',
        'quoted_id'           => 'string',
        'reply_enabled'       => 'boolean',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
    ];

    // قيم افتراضية آمنة
    protected $attributes = [
        'commission_deducted' => 0,
        'commission_amount'   => 0,
        'reply_enabled'       => 0,
    ];

    protected $appends = [
        'transfer_type_name',
        'message_type_name',
        'status_name',
    ];

    // ========================= الأحداث (ربط مع sms_messages) =========================

    protected static function booted()
    {
        static::saved(function (WhatsTransfer $transfer) {
            // 1) لازم يكون عندنا رقم حساب
            if (empty($transfer->whats_account)) {
                return;
            }

            // 2) مفتاح الربط في sms_messages
            $key = [
                'entity_id'     => $transfer->entity_id,
                'sender_number' => $transfer->whats_account,
            ];

            // 3) الشروط المنطقية
            $replyEnabled = (bool) $transfer->reply_enabled;

            $statusOk = in_array(
                (int) $transfer->status,
                [self::STATUS_REVIEWED, self::STATUS_REJECTED],
                true
            );

            $message = trim((string) ($transfer->robot_result_message ?? ''));
            $hasMessage = $message !== '';

            if ($replyEnabled && $statusOk && $hasMessage) {
                // ✅ أنشئ أو حدّث سجل sms_messages
                SmsMessage::updateOrCreate(
                    $key,
                    [
                        'original_message' => $message,
                        'active'           => true,
                    ]
                );
            } else {
                // ❌ عطّل أي قاعدة مرتبطة بهذا الحساب إن وجدت
                SmsMessage::where($key)->update(['active' => false]);
            }
        });
    }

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

    /**
     * ✅ ربط الحوالة بحساب من جدول tbl_accounts
     * from_account_id → tbl_accounts.id
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(TblAccount::class, 'from_account_id');
    }

    /**
     * قاعدة SMS المرتبطة بهذا الحساب (whats_account)
     */
    public function smsRule(): HasOne
    {
        return $this->hasOne(SmsMessage::class, 'sender_number', 'whats_account')
            ->where('entity_id', $this->entity_id);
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
