<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocaleFromSession
{
    public function handle(Request $request, Closure $next)
    {
        $locale = Session::get('locale');
        if ($locale && in_array($locale, ['ar', 'en'])) {
            App::setLocale($locale);
        }
        return $next($request);
    }
}


