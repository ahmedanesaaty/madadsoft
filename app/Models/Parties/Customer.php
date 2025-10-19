<?php

namespace App\Models\Parties;

use App\Models\Parties\Scopes\PartyCustomerScope;


class Customer extends Party 
{
    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PartyCustomerScope);
      
    }
}
