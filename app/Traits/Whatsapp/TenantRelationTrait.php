<?php

namespace App\Traits\Whatsapp;
use App\Models\Whatsapp\Contact;
use App\Models\Whatsapp\WhatsTransfer;
trait TenantRelationTrait
{
    //
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
    public function whatsTransfers()
    {
        return $this->hasMany(WhatsTransfer::class);
    }
}
