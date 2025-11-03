<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Foundation\Http\Events\RequestHandled;

class PerfTraceServiceProvider extends ServiceProvider
{
    /** حالة التتبّع خلال الطلب الحالي (static تكفي ضمن نفس الطلب) */
    private static array $state = [];

    public function register(): void {}

    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return; // لا تتبع أثناء أوامر artisan
        }

        $file = storage_path('logs/perf-trace.log');
        @is_dir(dirname($file)) || @mkdir(dirname($file), 0777, true);

        // بداية الطلب
        self::$state = [
            'start'     => microtime(true),
            'sql_ms'    => 0.0,
            'sql_count' => 0,
            'timeline'  => [['t' => microtime(true), 'label' => 'start']],
        ];

        // متى تُطابَق الراوت
        Event::listen(RouteMatched::class, function () {
            self::$state['timeline'][] = ['t' => microtime(true), 'label' => 'route.matched'];
        });

        // زمن الاستعلامات + عددها
        DB::listen(function ($q) {
            $t = (float) ($q->time ?? 0.0);
            self::$state['sql_ms']    = (self::$state['sql_ms'] ?? 0) + $t;
            self::$state['sql_count'] = (self::$state['sql_count'] ?? 0) + 1;
        });

        // نهاية المعالجة (قبل الإرسال للمتصفح)
        Event::listen(RequestHandled::class, function () {
            self::$state['timeline'][] = ['t' => microtime(true), 'label' => 'request.handled'];
        });

        // عند إنهاء الطلب اكتب السطر
        $write = function () use ($file) {
            try {
                $st   = self::$state;
                $base = (float) ($st['start'] ?? microtime(true));
                $reqMs = (microtime(true) - $base) * 1000;

                $timeline = [];
                foreach (($st['timeline'] ?? []) as $pt) {
                    $timeline[] = [
                        'ms'    => round(((float) $pt['t'] - $base) * 1000, 1),
                        'label' => $pt['label'] ?? '',
                    ];
                }

                $payload = [
                    'tag'         => 'PERF',
                    'method'      => request()->method(),
                    'uri'         => request()->getRequestUri(),
                    'livewire'    => request()->headers->has('X-Livewire'),
                    'req_ms'      => round($reqMs, 1),
                    'sql_ms'      => round((float) ($st['sql_ms'] ?? 0), 1),
                    'sql_count'   => (int) ($st['sql_count'] ?? 0),
                    'timeline'    => $timeline,
                    'mem_peak_mb' => round(memory_get_peak_usage(true) / 1048576, 1),
                ];

                @file_put_contents(
                    $file,
                    json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
                    FILE_APPEND | LOCK_EX
                );
            } catch (\Throwable $e) {
                // تجاهل
            } finally {
                self::$state = [];
            }
        };

        app()->terminating($write);
        register_shutdown_function($write);
    }
}
