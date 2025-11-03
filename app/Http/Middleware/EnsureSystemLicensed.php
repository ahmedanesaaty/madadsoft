<?php
namespace App\Http\Middleware;
use App\Services\FeatureGate;
use Closure;
use Illuminate\Http\Request;

class EnsureSystemLicensed
{
    public function handle(Request $request, Closure $next, string $systemKey, string $tier='base')
    {
        $user = $request->user();
        if (!$user) abort(401);
        if ($tier === 'pro' && !FeatureGate::licensed((int)$user->company_id, $systemKey)) {
            abort(403, 'الوظيفة تتطلب ترخيصًا نشطًا');
        }
        return $next($request);
    }
}
