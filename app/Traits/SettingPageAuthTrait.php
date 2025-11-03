<?php

namespace App\Traits;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Illuminate\Support\Facades\Auth;
trait SettingPageAuthTrait
{
    //
    use HasPageShield;
    public static function shouldRegisterNavigation(): bool
    {
        return true;
        return auth()->user()->user_type != 3;
    }
}
