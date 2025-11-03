<?php

namespace App\Models\recharge;

use App\Models\BaseEntityModel;
use App\Traits\DisableEntityScopeTrait;
use IFRS\Models\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class YemenNetOffers extends BaseEntityModel
{
    use HasFactory,DisableEntityScopeTrait;
    protected $table = 'yemen_net_offers';
    protected $guerded = [''];

    // protected $casts = [
    //     'yemen_net_offers' => 'array',
    // ];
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
