<?php

namespace App\Filament\App\Resources\WhatsTransferErrorResource\Pages;

use App\Filament\App\Resources\WhatsTransferErrorResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions;

class ManageWhatsTransferErrors extends ManageRecords
{
    protected static string $resource = WhatsTransferErrorResource::class;

    protected function getHeaderActions(): array
    {
        // بدون CreateAction لإخفاء زر "إضافة"
        return [
            // Actions\CreateAction::make()->label('إضافة خطأ')->hidden(), // لو أردت إظهاره لاحقًا
        ];
    }
}
