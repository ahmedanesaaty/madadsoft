<?php

namespace App\Models\halls;

use App\Models\BaseEntityModel;
use App\Models\Entity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Insurance extends BaseEntityModel
{
    use HasFactory;

    protected $table = 'Insurance';

    protected $fillable = [
        'uuid',
        'type',
        'notes',
        'hall_id',
        'entity_id'
    ];
    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
            $model->uuid = $model->entity_id;
           // $model->entitie_id = Auth::user()->entity_id;
        });
    }
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         $model->uuid = (string) \Illuminate\Support\Str::uuid();
    //     });
    // }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }
    public function Condation(): HasMany
    {
        return $this->hasMany(Insurance::class, 'insurance');
    }
    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
}
