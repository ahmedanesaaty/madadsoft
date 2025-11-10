<?php
// app/Filament/App/Resources/TblCurrencySmsResource/Pages/ManageTblCurrencySms.php

namespace App\Filament\App\Resources\TblCurrencySmsResource\Pages;

use App\Filament\App\Resources\TblCurrencySmsResource;
use Filament\Resources\Pages\ManageRecords;

class ManageTblCurrencySms extends ManageRecords
{
    protected static string $resource = TblCurrencySmsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make()->label('إضافة'),
        ];
    }
}
