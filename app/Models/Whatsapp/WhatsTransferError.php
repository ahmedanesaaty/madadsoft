<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel; // لو عندك BaseEntityModel للتينانت
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsTransferError extends BaseEntityModel
{
    protected $table = 'tblwhats_transfer_errors';

    protected $fillable = [
        'entity_id',
        'transfer_id',
        'original_message',
        'reject_reason',
        'message_source',
    ];

    protected $casts = [
        'entity_id'      => 'integer',
        'transfer_id'    => 'integer',
        'message_source' => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Whatsapp\WhatsTransfer::class, 'transfer_id');
    }
}
