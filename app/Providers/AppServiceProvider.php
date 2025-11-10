<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Http\Events\RequestHandled;

use Laravel\Jetstream\Jetstream;
use Spatie\Permission\PermissionRegistrar;

// Models
use App\Models\Accounts\Entity;
use App\Models\Account;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // أبقِه خفيفًا بدون تسجيلات ثقيلة
    }

    public function boot(): void
    {
        /* ===================== 1) ضبطات آمنة وخفيفة ===================== */

        // ثبِّت طول السلاسل فقط عند استخدام MySQL لتفادي مشاكل المفاتيح
        try {
            if (config('database.default') === 'mysql') {
                Schema::defaultStringLength(191);
            }
        } catch (\Throwable) {
            // تجاهُل آمن
        }

        // مسار قوالب Shield (إن وُجد)
        if (is_dir(resource_path('views/vendor/filament/shield'))) {
            View::addNamespace('filament.shield', resource_path('views/vendor/filament/shield'));
        }

        // ربط Jetstream بنماذجك (محمي try/catch)
        if (class_exists(Account::class)) {
            try {
                Jetstream::useUserModel(Account::class);
            } catch (\Throwable $e) {
                Log::warning('Jetstream::useUserModel failed: ' . $e->getMessage());
            }
        }
        if (class_exists(Entity::class)) {
            try {
                Jetstream::useTeamModel(Entity::class);
            } catch (\Throwable $e) {
                Log::warning('Jetstream::useTeamModel failed: ' . $e->getMessage());
            }
        }

        // تحميل مجلدات المايجريشن فقط في الـ Console (تخفيف لطلبات الويب)
        if (app()->runningInConsole()) {
            $paths = [
                database_path('migrations/stocks'),
                database_path('migrations/whatsapp'),
                database_path('migrations/recharge'),
                database_path('migrations/wallet'),
                database_path('migrations/Trips'),
                database_path('migrations/clinics'),
                database_path('migrations/halls'),
            ];
            $paths = array_values(array_filter($paths, 'is_dir'));
            if ($paths) {
                $this->loadMigrationsFrom($paths);
            }
        }

        // لا تمسح كاش صلاحيات Spatie إلا في الـ Console
        if (app()->runningInConsole() && class_exists(PermissionRegistrar::class)) {
            try {
                app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
            } catch (\Throwable $e) {
                Log::warning('PermissionRegistrar::forgetCachedPermissions failed: ' . $e->getMessage());
            }
        }

        // إصلاح app.url بدون فرض قيم خطرة + فرض HTTPS فقط عند الحاجة
        if (! app()->runningInConsole()) {
            try {
                $configured = (string) config('app.url');
                if ($configured === '' || str_contains($configured, 'localhost:8000')) {
                    $root = request()->getSchemeAndHttpHost();
                    if ($root) {
                        Config::set('app.url', $root);
                    }
                }
            } catch (\Throwable) {
                // تجاهُل آمن
            }

            try {
                if (str_starts_with((string) config('app.url'), 'https://')) {
                    URL::forceScheme('https');
                }
            } catch (\Throwable) {
                // تجاهُل آمن
            }
        }

        /* ===================== 2) مراقبة الاستعلامات البطيئة ===================== */
        $slowMs = (int) env('DB_SLOW_MS', 150);
        DB::listen(function (QueryExecuted $event) use ($slowMs) {
            try {
                $ms = (int) ($event->time ?? 0);
                if ($ms >= $slowMs) {
                    Log::warning('SLOW_QUERY', [
                        'ms'             => $ms,
                        'sql'            => (string) $event->sql,
                        'bindings_count' => is_countable($event->bindings) ? count($event->bindings) : 0,
                        'connection'     => $event->connectionName ?? null,
                    ]);
                }
            } catch (\Throwable) {
                // تجاهُل آمن
            }
        });

        /* ===================== 3) مؤشرات الأداء لكل طلب ويب ===================== */
        if (! app()->runningInConsole()) {
            try {
                $start = microtime(true);
                $threshold = (float) env('PERF_WEB_MIN_MS', 500);

                // مُجمّع خفيف للاستهلاك داخل الطلب
                $agg = [
                    'db_ms' => 0.0, 'db_count' => 0,
                    'slow_queries' => [], // [['ms'=>int,'sql'=>string], ...]
                ];

                // تراكم زمن/عدد الاستعلامات + التقاط البطيء داخل نفس الطلب
                DB::listen(function (QueryExecuted $q) use (&$agg, $slowMs) {
                    try {
                        $ms = is_numeric($q->time ?? null) ? (float) $q->time : 0.0;
                        $agg['db_ms'] += $ms;
                        $agg['db_count']++;
                        if ($ms >= $slowMs) {
                            $agg['slow_queries'][] = ['ms' => (int) round($ms), 'sql' => (string) $q->sql];
                        }
                    } catch (\Throwable) {
                        // تجاهُل آمن
                    }
                });

                // عند إنهاء الطلب
                Event::listen(RequestHandled::class, function (RequestHandled $e) use (&$agg, $start, $threshold) {
                    try {
                        $reqMs = (microtime(true) - $start) * 1000.0;
                        if ($reqMs < $threshold) {
                            return;
                        }

                        $req = $e->request;
                        $res = $e->response;

                        // Livewire؟
                        $uri = method_exists($req, 'getRequestUri') ? (string) $req->getRequestUri() : '';
                        $isLw = ($req->headers->has('X-Livewire') || str_starts_with($uri, '/livewire/'));
                        $kb = null;
                        if ($isLw) {
                            try {
                                $kb = round(strlen((string) $req->getContent()) / 1024, 1);
                            } catch (\Throwable) {
                                $kb = null;
                            }
                        }

                        // أقوى 5 استعلامات بطيئة داخل الطلب
                        $topSql = $agg['slow_queries'];
                        usort($topSql, fn ($a, $b) => $b['ms'] <=> $a['ms']);
                        $topSql = array_slice($topSql, 0, 5);

                        // تعريفات الراوت/الأكشن
                        $route = $req->route();
                        $routeName = $route ? ($route->getName() ?? null) : null;
                        $action = $route ? ($route->getActionName() ?? null) : null;

                        $payload = [
                            'tag'           => 'PERF_WEB',
                            'req_ms'        => round($reqMs, 1),

                            'db_ms'         => round($agg['db_ms'], 1),
                            'db_count'      => $agg['db_count'],

                            'method'        => $req->getMethod(),
                            'status'        => method_exists($res, 'getStatusCode') ? $res->getStatusCode() : null,
                            'uri'           => $uri,
                            'route'         => ['name' => $routeName, 'action' => $action],

                            'livewire'      => $isLw,
                            'lw_payload_kb' => $kb,

                            'drivers'       => [
                                'session' => config('session.driver'),
                                'cache'   => config('cache.default'),
                            ],
                            'php'           => [
                                'sapi'    => php_sapi_name(),
                                'xdebug'  => extension_loaded('xdebug'),
                                'opcache' => function_exists('opcache_get_status') ? (bool) opcache_get_status(false) : null,
                            ],
                            'mem_peak_mb'   => round(memory_get_peak_usage(true) / 1048576, 1),

                            'slow_queries'  => $topSql,
                        ];

                        Log::warning('PERF_WEB', $payload);
                    } catch (\Throwable) {
                        // تجاهُل آمن
                    }
                });
            } catch (\Throwable) {
                // تجاهُل آمن
            }
        }
    }
}
