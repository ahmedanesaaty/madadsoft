<?php
namespace App\Filament\App\Resources\CustomermltiwalletResource\Pages;

use App\Filament\App\Resources\CustomermltiwalletResource;
use Filament\Resources\Pages\EditRecord;

class EditCustomermltiwallet extends EditRecord
{
    protected static string $resource = CustomermltiwalletResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}