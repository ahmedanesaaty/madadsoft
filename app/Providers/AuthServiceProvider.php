<?php


namespace App\Providers;


use App\Services\FeatureGate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;


class AuthServiceProvider extends ServiceProvider
{
public function boot(): void
{
Gate::before(function ($user, $ability) {
if (!is_string($ability) || !str_contains($ability, '.')) return null;
[$system, $action] = explode('.', $ability, 2);
$isPro = str_contains($action, 'ifrs') || str_contains($action, 'pro') || str_contains($action, 'admin') || str_contains($action, 'consolidated') || str_contains($action, 'multi');
if ($isPro && !FeatureGate::licensed((int) $user->company_id, $system)) {
return false;
}
return null;
});
}
}