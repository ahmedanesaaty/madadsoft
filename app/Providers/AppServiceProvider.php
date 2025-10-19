<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Laravel\Jetstream\Jetstream;
use Illuminate\Support\Facades\Config;
use Spatie\Permission\PermissionRegistrar;

// Models — تأكد من مساراتهم إن لزم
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

        if (is_dir(resource_path('views/vendor/filament/shield'))) {
            View::addNamespace('filament.shield', resource_path('views/vendor/filament/shield'));
        }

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

        if (class_exists(\TomatoPHP\FilamentAlerts\Facades\FilamentAlerts::class)
            && class_exists(\TomatoPHP\FilamentAlerts\Services\Concerns\NotificationUser::class)
        ) {
            try {
                \TomatoPHP\FilamentAlerts\Facades\FilamentAlerts::register(
                    \TomatoPHP\FilamentAlerts\Services\Concerns\NotificationUser::make(Account::class)
                        ->label('Account')
                        ->color('primary')
                        ->icon('heroicon-o-bell')
                );
            } catch (\Throwable $e) {
                Log::warning('FilamentAlerts registration failed: ' . $e->getMessage());
            }
        }

        // لا تسجيل دخول تلقائي — لا auto-login هنا

        // تسجيل مستمع للحدث **بأمان** فقط إن كانت الكلاسات موجودة (نفحص بالأسماء كسلاسل لتجنّب تحذيرات المحرر)
        if (class_exists('App\\Events\\RechargeBalanceCreated') && class_exists('App\\Listeners\\CreateAccountingEntryForRecharge')) {
            try {
                Event::listen('App\\Events\\RechargeBalanceCreated', ['App\\Listeners\\CreateAccountingEntryForRecharge', 'handle']);
            } catch (\Throwable $e) {
                Log::warning('Event listener registration failed: ' . $e->getMessage());
            }
        }

        // تم إلغاء تسجيل الـ Policies

        $this->loadMigrationsFrom(array_filter([
            database_path('migrations/stocks'),
            database_path('migrations/whatsapp'),
            database_path('migrations/recharge'),
            database_path('migrations/wallet'),
            database_path('migrations/Trips'),
            database_path('migrations/clinics'),
            database_path('migrations/halls'),
        ], function ($path) {
            return is_dir($path);
        }));

        // تم إلغاء نظام الـ Policies لتجنب المشاكل
        // Gate::guessPolicyNamesUsing(...);

        if (class_exists(PermissionRegistrar::class)) {
            try {
                app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
            } catch (\Throwable $e) {
                Log::warning('PermissionRegistrar::forgetCachedPermissions failed: ' . $e->getMessage());
            }
        }

        // Database slow query profiler (toggle via .env)
        if ((bool) env('DB_PROFILE', false)) {
            DB::listen(function ($query) {
                try {
                    $ms = (int) ($query->time ?? 0);
                    $threshold = (int) env('DB_SLOW_MS', 150);
                    if ($ms < $threshold) return;
                    Log::warning('SLOW_QUERY', [
                        'ms' => $ms,
                        'sql' => (string) $query->sql,
                        'bindings_count' => is_countable($query->bindings) ? count($query->bindings) : 0,
                    ]);
                } catch (\Throwable) {}
            });
        }

        // Fix app.url at runtime if left at default localhost:8000 to avoid self-URL timeouts
        if (! app()->runningInConsole()) {
            try {
                $configured = (string) config('app.url');
                if ($configured === '' || str_contains($configured, 'localhost:8000')) {
                    $root = request()->getSchemeAndHttpHost();
                    if ($root) {
                        Config::set('app.url', $root);
                    }
                }
            } catch (\Throwable) {}
        }

    }
}
