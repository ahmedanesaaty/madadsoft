<?php

namespace App\Filament\Admin\Pages;

use App\Models\Accounts\Entity;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class AdminDashboard extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'الرئيسية';
    protected static ?string $title           = 'الرئيسية – شركات وأنظمة مرخَّصة';

    // نستخدم هذا الـ Blade
    protected static string $view = 'filament.admin.pages.admin-dashboard';

    // تظهر في أعلى القائمة
    protected static ?int $navigationSort = -10;

    /**
     * نحمل الشركات + الأنظمة المفعّلة لها باستعلام واحد فقط
     *
     * @var \Illuminate\Support\Collection<int,\App\Models\Accounts\Entity>|null
     */
    public ?Collection $companies = null;

    public function mount(): void
    {
        // ✅ استعلام واحد يجلب:
        // - كل الشركات
        // - الطلبات المعتمدة (approved) لكل شركة
        $this->companies = Entity::query()
            ->with(['moduleRequests' => function ($q) {
                $q->where('status', 'approved')
                  ->orderBy('module');
            }])
            ->orderBy('name')
            ->get();
    }
}
