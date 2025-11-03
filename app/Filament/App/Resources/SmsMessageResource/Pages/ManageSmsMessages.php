<?php

namespace App\Filament\App\Resources\SmsMessageResource\Pages;

use App\Filament\App\Resources\SmsMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSmsMessages extends ManageRecords
{
    protected static string $resource = SmsMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة رسالة'),
        ];
    }
}
