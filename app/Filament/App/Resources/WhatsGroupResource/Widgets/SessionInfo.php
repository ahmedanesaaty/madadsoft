<?php

namespace App\Filament\App\Resources\WhatsGroupResource\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class SessionInfo extends Widget
{
    protected static string $view = 'filament.widgets.session-info';
    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $u = Filament::auth()->user();
        $owner = $u?->name ?? $u?->email ?? '—';

        // استخدم حالة الجلسة المخبأة داخل المورد لتفادي اتصال HTTP عند كل تحميل رأس الصفحة
        $status = '';
        try {
            /** @var array{norm?:string}|array $state */
            $state = \App\Filament\App\Resources\WhatsGroupResource::sessionStatesCached();
            $status = (string)($state['norm'] ?? '');
        } catch (\Throwable) {
            // تجاهل أي خطأ — مجرد عرض الواجهة
        }

        return compact('owner', 'status');
    }
}
