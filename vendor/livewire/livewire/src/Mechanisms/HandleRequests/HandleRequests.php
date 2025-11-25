<?php

namespace Livewire\Mechanisms\HandleRequests;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Livewire\Features\SupportScriptsAndAssets\SupportScriptsAndAssets;
use Livewire\Mechanisms\Mechanism;

use function Livewire\trigger;

class HandleRequests extends Mechanism
{
    protected $updateRoute;

    function boot()
    {
        if (! $this->updateRoute) {
            app($this::class)->setUpdateRoute(function ($handle) {
                return Route::post('/livewire/update', $handle)->middleware('web');
            });
        }

        $this->skipRequestPayloadTamperingMiddleware();
    }

    function getUpdateUri()
    {
        return (string) str(
            route($this->updateRoute->getName(), [], false)
        )->start('/');
    }


    function skipRequestPayloadTamperingMiddleware()
    {
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::skipWhen(function () {
            return $this->isLivewireRequest();
        });

        \Illuminate\Foundation\Http\Middleware\TrimStrings::skipWhen(function () {
            return $this->isLivewireRequest();
        });
    }

    function setUpdateRoute($callback)
    {
        $route = $callback([self::class, 'handleUpdate']);

        if (! str($route->getName())->endsWith('livewire.update')) {
            $route->name('livewire.update');
        }

        $this->updateRoute = $route;
    }

    function isLivewireRequest()
    {
        return request()->hasHeader('X-Livewire');
    }

    function isLivewireRoute()
    {
        $route = request()->route();

        if (! $route) return false;

        return $route->named('*livewire.update');
    }

    function handleUpdate()
    {
        $__start = microtime(true); 
        $memBefore = memory_get_usage(true);

        try {
            $requestPayload = request(key: 'components', default: []);

            $finish = trigger('request', $requestPayload);
            $requestPayload = $finish($requestPayload);

            $componentResponses = [];

            foreach ($requestPayload as $componentPayload) {
                $t1 = microtime(true);
                $snapshot = json_decode($componentPayload['snapshot'], associative: true);
                $updates = $componentPayload['updates'];
                $calls = $componentPayload['calls'];

                [ $snapshot, $effects ] = app('livewire')->update($snapshot, $updates, $calls);

                Log::debug('🧩 LIVEWIRE step:update', [
                    'ms' => round((microtime(true) - $t1) * 1000, 1),
                    'component' => $snapshot['memo']['name'] ?? 'unknown',
                ]);

                $componentResponses[] = [
                    'snapshot' => json_encode($snapshot),
                    'effects' => $effects,
                ];
            }

            $t2 = microtime(true);
            $responsePayload = [
                'components' => $componentResponses,
                'assets' => SupportScriptsAndAssets::getAssets(),
            ];
            Log::debug('🧩 LIVEWIRE step:response', [
                'ms' => round((microtime(true) - $t2) * 1000, 1),
            ]);

            $finish = trigger('response', $responsePayload);
            $result = $finish($responsePayload);
        } finally {
            $elapsed = round((microtime(true) - $__start) * 1000, 1);
            $memAfter = memory_get_peak_usage(true);
            Log::warning('🔥 LIVEWIRE_UPDATE_TIME', [
                'total_ms' => $elapsed,
                'mem_mb' => round($memAfter / 1048576, 1),
                'uri' => request()->path(),
                'db_count' => count(\DB::getQueryLog() ?? []),
            ]);
        }

        return $result;
    }
}
