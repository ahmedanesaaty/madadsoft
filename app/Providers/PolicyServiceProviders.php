<?php

namespace App\Providers;

use App\Models\wallet\CustomerWallet;
use App\Policies\wallet\CustomerWalletPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

// ADDED: نحتاج هذه للاستعلام عن هوية اللوحة
use Filament\Facades\Filament;
// ADDED: موديل الدخول لديك
use App\Models\Account;

class PolicyServiceProviders extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Gate::policy(CustomerWallet::class, CustomerWalletPolicy::class);

        // ADDED: إخفاء/منع موارد Account داخل لوحة app فقط
        Gate::before(function ($user, string $ability, array $arguments = []) {
            // لو ما في لوحة حالياً لا تعمل أي شيء
            $panelId = Filament::getCurrentPanel()?->getId();
            if ($panelId !== 'app') {
                return null; // اترك بقية السياسات تعمل طبيعي
            }

            // نتأكد أن الطلب متعلق بموديل Account (كلاسين: كلاس أو سجل)
            $arg0 = $arguments[0] ?? null;
            $isAccountModel = $arg0 === Account::class || $arg0 instanceof Account;

            if (! $isAccountModel) {
                return null; // ليس مورد "المستخدمين/الحسابات"
            }

            // امنع كل القدرات الأساسية على Account داخل لوحة app
            if (in_array($ability, ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'])) {
                return false; // هذا يكفي لإخفائه من السايدبار ومنع الوصول المباشر
            }

            return null; // لباقي القدرات دع النظام يقرر
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
