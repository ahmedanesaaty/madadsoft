<?php

namespace App\Models\Whatsapp;

use App\Models\BaseEntityModel;

class WhatsCustomerLink extends BaseEntityModel
{
    protected $table = 'wa_customers';

protected $fillable = [
    'entity_id',
    'session_name',
    'customer_jid',
    'customer_name',
    'customer_number',
    'account_name',
    'transfer_type',
    'currency',
    'entity_name',
    'allow_in_group',     // جديد
    'allow_in_private',
    'active',
];

protected $casts = [
    'allow_in_group'   => 'boolean', // جديد
    'allow_in_private' => 'boolean',
    'active'           => 'boolean',
    'transfer_type'    => 'integer',
];



    // public function entity() { return $this->belongsTo(\App\Models\Ifrs\Entity::class, 'entity_id'); }
}
