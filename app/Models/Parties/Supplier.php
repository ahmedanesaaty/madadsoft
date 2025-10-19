<?php

namespace App\Models\Parties;
use App\Models\Parties\Scopes\PartySupplierScope;

class Supplier extends Party
{
    public function __construct($attributes = [])
    {
        // $this->fillable = array_merge($this->fillable, parent::$fillable);

        $attributes['party_type'] = 2;
        parent::__construct($attributes);

    }

    public static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PartySupplierScope);
      
    }
}
