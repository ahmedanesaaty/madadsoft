<?php

namespace App\Filament\App\Resources\SmsAccountResource\Pages;

use App\Filament\App\Resources\SmsAccountResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSmsAccounts extends ManageRecords
{
    protected static string $resource = SmsAccountResource::class;

    protected function getHeaderActions(): array
    {
        // سنستخدم HeaderActions الافتراضية من الريسورس (CreateAction موجود في table->headerActions)
        return [];
    }
}
