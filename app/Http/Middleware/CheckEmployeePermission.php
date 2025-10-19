<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Enums\SystemModule;
use Symfony\Component\HttpFoundation\Response;

class CheckEmployeePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  (view, create, edit, delete)
     * @param  string  $module  (SystemModule value)
     */
    public function handle(Request $request, Closure $next, string $permission, string $module): Response
    {
        $employee = auth('employees')->user();

        // Check if employee is authenticated
        if (!$employee) {
            abort(403, __('employee.general.unauthorized'));
        }

        // Check if employee is active
        if (!$employee->is_active) {
            abort(403, __('employee.general.inactive_employee'));
        }

        // Check if employee has permission
        if (!$employee->hasPermission($permission, $module)) {
            abort(403, __('employee.general.no_permission'));
        }

        return $next($request);
    }
}

