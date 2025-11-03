<?php

namespace App\Http\Middleware;

use App\Enums\SystemModule;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    public function handle(Request $request, Closure $next, string $module = null): Response
    {
        if (!$module) {
            return $next($request);
        }

        $tenant = filament()->getTenant();
        if (!$tenant) {
            abort(403, 'غير مصرح لك بالوصول');
        }

        try {
            $moduleEnum = SystemModule::from($module);
            if (!$tenant->hasModuleAccess($moduleEnum)) {
                abort(403, 'هذا النظام غير مرخص لشركتك');
            }
        } catch (\ValueError $e) {
            abort(404, 'النظام غير موجود');
        }

        return $next($request);
    }
}
