<?php

namespace App\Models\halls;

use App\Models\BaseEntityModel;
use Illuminate\Support\Facades\Auth;
use App\Models\Entity;
use Illuminate\Container\Attributes\Auth as AuthAttribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Hall extends BaseEntityModel implements HasMedia
// implements HasMedia, InteractsWithMedia
{
    use HasFactory;
    // use HasMedia;
    use InteractsWithMedia;

    protected $table = 'halls_tbl';

    protected $fillable = [
        'name',
        'address',
        'city',
        'mobile',
        'contact_person',
        'about_halls',
        'notes',
        'condation',
        'entity_id'
    ];
    protected static function boot() {
        parent::boot();

    static::creating(function ($model) {

        // if (Auth::check() && empty($model->user_id)) {
            // $model->uuid = Auth::user()->entity_id;
           // $model->entitie_id = Auth::user()->entity_id;
        });
    }

    public function bookingPrices(): HasMany
    {
        return $this->hasMany(BookingPrice::class, 'hall_id');
    }

    public function bookingConditions(): HasMany
    {
        return $this->hasMany(BookingCondition::class, 'hall_id');
    }

    public function eventTypes(): HasMany
    {
        return $this->hasMany(EventType::class, 'hall_id');
    }
    // public function registerMediaCollections(): void
    // {
    //     $this->addMediaCollection('images');
    // }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')
            ->singleFile();

        $this->addMediaCollection('gallery');

        $this->addMediaCollection('videos');
    }
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->sharpen(10);
    }

    public function prepareToAttachMedia(Media $media, FileAdder $fileAdder)
    {
        // Example: Add custom metadata to the media object
        $media->custom_property = 'some_value';
    }
    // public function entity(): BelongsTo{
    //     return $this->belongsTo(Entity::class);
    // }
}
