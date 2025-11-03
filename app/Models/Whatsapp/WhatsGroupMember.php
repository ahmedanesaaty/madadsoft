<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;

class WhatsGroupMember extends BaseEntityModel
{
    protected $table = 'wa_group_members';

    protected $fillable = [
        'entity_id',
        'group_id',
        'member_jid',
        'member_id_clean',
        'member_name',
        'active',
        'notes',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function group()
    {
        return $this->belongsTo(WhatsGroupLink::class, 'group_id');
    }
}
