<?php

namespace App\Filament\App\Resources\HR\EntityEmployeeResource\Pages;

use App\Filament\App\Resources\HR\EntityEmployeeResource;
use Filament\Resources\Pages\ListRecords;

class ListEntityEmployees extends ListRecords
{
    protected static string $resource = EntityEmployeeResource::class;

    // تعطيل أزرار الهيدر الافتراضية (التي منها زر إنشاء الثاني)
    protected function getHeaderActions(): array
    {
        return []; // لا نريد زر إنشاء هنا — عندنا زر واحد داخل table->headerActions
    }
}
