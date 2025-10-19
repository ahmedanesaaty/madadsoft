<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Auth;

class TeamsPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   

    public function handle($request, \Closure $next){
     //   dd(auth()->user()->entity);
        if(!empty(auth()->user()) && auth()->user()->entity){
            // session value set on login
           // setPermissionsTeamId(auth()->user()->entity);
            //app(PermissionRegistrar::class)->setPermissionsTeamId(auth()->user()->company_id);
            session(['entity_id' =>auth('')->user()->company_id ]);

        }
     //   app(PermissionRegistrar::class)->setPermissionsTeamId(auth()->user()->entity);
      //setPermissionsTeamId(55);
        // other custom ways to get team_id
        /*if(!empty(auth('api')->user())){
            // `getTeamIdFromToken()` example of custom method for getting the set team_id 
            setPermissionsTeamId(auth('api')->user()->getTeamIdFromToken());
        }*/
    // dd( getPermissionsTeamId(),auth()->user(),session()->all());
        return $next($request);
    }
}
