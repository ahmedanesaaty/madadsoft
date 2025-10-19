<?php

namespace App\Models\recharge;

use App\Models\BaseEntityModel;
use App\Traits\DisableEntityScopeTrait;
use IFRS\Models\Entity;
// use IFRS\Models\Entity as ModelsEntity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class WhyOffers extends BaseEntityModel
{
    use HasFactory,DisableEntityScopeTrait;

    protected $table='why_offers';
    protected $guarded=[''];

    public function entity(): BelongsTo{
        return $this->belongsTo(Entity::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->entitie_id = Auth::user()->entity_id;
        });
    }

}
