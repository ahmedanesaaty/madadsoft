<?php

namespace App\Filament\Resources\EntityDeviceLicenseResource\Pages;

use App\Filament\Resources\EntityDeviceLicenseResource;
use Filament\Resources\Pages\ListRecords;

class ListEntityDeviceLicenses extends ListRecords
{
    protected static string $resource = EntityDeviceLicenseResource::class;

    protected function getHeaderActions(): array
    {
        // لا نريد زر "إضافة" من هذه الشاشة
        return [];
    }
}
