<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Laravel\Jetstream\Jetstream;
use Spatie\Permission\PermissionRegistrar;

// Models
use App\Models\User;
use App\Models\Accounts\Entity;
use App\Models\Account;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // مسار قوالب Shield (إن وُجد)
        if (is_dir(resource_path('views/vendor/filament/shield'))) {
            View::addNamespace('filament.shield', resource_path('views/vendor/filament/shield'));
        }

        // Jetstream models (محمي try/catch)
        if (class_exists(Account::class)) {
            try { Jetstream::useUserModel(Account::class); } catch (\Throwable $e) {
                Log::warning('Jetstream::useUserModel failed: '.$e->getMessage());
            }
        }
        if (class_exists(Entity::class)) {
            try { Jetstream::useTeamModel(Entity::class); } catch (\Throwable $e) {
                Log::warning('Jetstream::useTeamModel failed: '.$e->getMessage());
            }
        }

        // Filament Alerts (اختياري)
        if (class_exists(\TomatoPHP\FilamentAlerts\Facades\FilamentAlerts::class)
            && class_exists(\TomatoPHP\FilamentAlerts\Services\Concerns\NotificationUser::class)
        ) {
            try {
                \TomatoPHP\FilamentAlerts\Facades\FilamentAlerts::register(
                    \TomatoPHP\FilamentAlerts\Services\Concerns\NotificationUser::make(Account::class)
                        ->label('Account')->color('primary')->icon('heroicon-o-bell')
                );
            } catch (\Throwable $e) {
                Log::warning('FilamentAlerts registration failed: '.$e->getMessage());
            }
        }

        // ⚠️ مهم: لا تفحص مجلدات المايجريشن في كل طلب — فقط أثناء أوامر Artisan
        if (app()->runningInConsole()) {
            $this->loadMigrationsFrom(array_filter([
                database_path('migrations/stocks'),
                database_path('migrations/whatsapp'),
                database_path('migrations/recharge'),
                database_path('migrations/wallet'),
                database_path('migrations/Trips'),
                database_path('migrations/clinics'),
                database_path('migrations/halls'),
            ], fn ($p) => is_dir($p)));
        }

        // لا تمسح كاش صلاحيات Spatie في كل طلب — فقط في الـ Console
        if (app()->runningInConsole() && class_exists(PermissionRegistrar::class)) {
            try { app()->make(PermissionRegistrar::class)->forgetCachedPermissions(); }
            catch (\Throwable $e) { Log::warning('PermissionRegistrar::forgetCachedPermissions failed: '.$e->getMessage()); }
        }

        // بروفايل SQL البطيء (يشغَّل فقط إذا DB_PROFILE=1)
        if ((bool) env('DB_PROFILE', false)) {
            DB::listen(function ($query) {
                try {
                    $ms = (int) ($query->time ?? 0);
                    $threshold = (int) env('DB_SLOW_MS', 150);
                    if ($ms >= $threshold) {
                        Log::warning('SLOW_QUERY', [
                            'ms' => $ms, 'sql' => (string) $query->sql,
                            'bindings_count' => is_countable($query->bindings) ? count($query->bindings) : 0,
                        ]);
                    }
                } catch (\Throwable) {}
            });
        }

        // إصلاح app.url إن تُركت على localhost
        if (! app()->runningInConsole()) {
            try {
                $configured = (string) config('app.url');
                if ($configured === '' || str_contains($configured, 'localhost:8000')) {
                    $root = request()->getSchemeAndHttpHost();
                    if ($root) { Config::set('app.url', $root); }
                }
            } catch (\Throwable) {}
        }

        // تتبّع خفيف لزمن الطلب/العرض/لايفواير (يعمل فقط إذا PERF_WEB=1)
        if ((bool) env('PERF_WEB', false)) {
            try {
                $start = microtime(true);
                $agg = ['db_ms'=>0.0,'db_count'=>0,'view_ms'=>0.0,'view_count'=>0,'view_stack'=>[],'views'=>[]];

                DB::listen(function ($q) use (&$agg) {
                    $ms = is_numeric($q->time ?? null) ? (float) $q->time : 0.0;
                    $agg['db_ms'] += $ms; $agg['db_count']++;
                });
                Event::listen('Illuminate\View\Events\Rendering', function ($e) use (&$agg) {
                    try { $name = method_exists($e->view,'name') ? $e->view->name() : (string)($e->view ?? 'view'); }
                    catch (\Throwable) { $name = 'view'; }
                    $agg['view_count']++; $agg['view_stack'][] = [$name, microtime(true)];
                });
                Event::listen('Illuminate\View\Events\Rendered', function ($e) use (&$agg) {
                    if (empty($agg['view_stack'])) return;
                    [$name,$t0] = array_pop($agg['view_stack']); $dt = (microtime(true)-$t0)*1000.0;
                    $agg['view_ms'] += $dt; $agg['views'][$name] = ($agg['views'][$name] ?? 0) + $dt;
                });
                Event::listen('Illuminate\Foundation\Http\Events\RequestHandled', function ($e) use (&$agg,$start) {
                    $req = $e->request; $res = $e->response;
                    $reqMs = (microtime(true)-$start)*1000.0;
                    $uri = method_exists($req,'getRequestUri') ? (string)$req->getRequestUri() : '';
                    $isLw = ($req->headers->has('X-Livewire') || str_starts_with($uri,'/livewire/'));
                    $kb = null; if ($isLw) { try { $kb = round(strlen((string)$req->getContent())/1024,1); } catch (\Throwable) {} }
                    $top = []; foreach ($agg['views'] as $n=>$ms) { $top[]=['name'=>$n,'ms'=>round($ms,1)]; }
                    usort($top, fn($a,$b)=>$b['ms']<=>$a['ms']); $top = array_slice($top,0,5);
                    $payload = [
                        'tag'=>'PERF_WEB','req_ms'=>round($reqMs,1),
                        'db_ms'=>round($agg['db_ms'],1),'db_count'=>$agg['db_count'],
                        'view_ms'=>round($agg['view_ms'],1),'view_count'=>$agg['view_count'],
                        'top_views'=>$top,'method'=>$req->getMethod(),'uri'=>$uri,
                        'livewire'=>$isLw,'lw_payload_kb'=>$kb,
                        'php'=>['sapi'=>php_sapi_name(),'xdebug'=>extension_loaded('xdebug'),
                                'opcache'=>function_exists('opcache_get_status') ? (bool) opcache_get_status(false) : null],
                        'mem_peak_mb'=>round(memory_get_peak_usage(true)/1048576,1),
                        'status'=>method_exists($res,'getStatusCode') ? $res->getStatusCode() : null,
                    ];
                    try { Log::channel('perf_http')->info('PERF_WEB', $payload); }
                    catch (\Throwable $ex) { Log::info('PERF_WEB', $payload); }
                });
            } catch (\Throwable $e) { /* ignore */ }
        }
    }
}
