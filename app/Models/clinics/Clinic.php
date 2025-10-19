<?php

namespace App\Models\clinics;

use App\Models\BaseEntityModel;
use App\Models\Entity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Clinic extends BaseEntityModel
{
    use HasFactory;

    protected $table = 'clinic_tbl';

    protected $fillable = [
        'clinic_name',
        'doctor_name',
        'phone',
        'Address',
        'notes',
        'image',
        'entity_id',
        'Specialization'
    ];
    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
            // $model->uuid = Auth::user()->entity_id;
           // $model->entitie_id = Auth::user()->entity_id;
        });
    }



    public function clinic_booking(): HasMany
    {
        return $this->hasMany(ClinicBooking::class, 'clinic_id');
    }

    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
}
