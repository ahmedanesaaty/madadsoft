<?php

namespace App\Models\Trips;

use Illuminate\Database\Eloquent\Model;
use IFRS\Models\Entity as IFEntity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class EntityImage extends IFEntity implements HasMedia
{
    use InteractsWithMedia;
    protected $table = 'ifrs_entities';
    protected $fillable = [
        'company_logo',
        'name',
        'address',
        'phone',
        // 'year_start',
        // 'multi_currency',
        // 'locale',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logo')
            ->singleFile();

        // $this->addMediaCollection('gallery');

        // $this->addMediaCollection('videos');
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
}
