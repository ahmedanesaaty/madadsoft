<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Accounts\Entity;
use App\Models\Whatsapp\WhatsTransfer;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmsMessage extends Model
{
    protected $table = 'sms_messages';

    protected $fillable = [
        'entity_id',
        'sender_number',
        'original_message',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * الجهة المالكة (الشركة / الـ Entity)
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    /**
     * جميع الحوالات التي تستخدم هذا الحساب كـ whats_account
     */
    
    public function whatsTransfers(): HasMany
    {
        return $this->hasMany(WhatsTransfer::class, 'whats_account', 'sender_number')
            ->where('entity_id', $this->entity_id);
    }
}
