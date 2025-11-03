<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Provider extends Model
{
    use HasFactory;

    protected $table = 'providers';

    protected $fillable = ['name', 'domain', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('wa:active_provider_base'));
        static::deleted(fn () => Cache::forget('wa:active_provider_base'));
    }
}
