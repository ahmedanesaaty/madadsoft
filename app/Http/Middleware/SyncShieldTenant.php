<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SyncShieldTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (Filament::hasTenancy()) {
            if(Auth::guard('accounts')->user()?->entity)
            setPermissionsTeamId(Filament::getTenant()??Auth::guard('accounts')->user()?->entity->id);
           
        }
      //  setPermissionsTeamId(Auth::guard('accounts')->user()->current_team_id);
      //  dd(Filament::getTenant(),getPermissionsTeamId(),Auth::guard('accounts')->user()->current_team_id,Auth::guard('accounts')->user()->entity);
        return $next($request);
    }
}
