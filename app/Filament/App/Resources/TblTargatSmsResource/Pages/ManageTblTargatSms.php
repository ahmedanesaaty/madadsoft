<?php

namespace App\Filament\App\Resources\TblTargatSmsResource\Pages;

use App\Filament\App\Resources\TblTargatSmsResource;
use Filament\Resources\Pages\ManageRecords;

class ManageTblTargatSms extends ManageRecords
{
    protected static string $resource = TblTargatSmsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make()->label('إضافة'),
        ];
    }
}
