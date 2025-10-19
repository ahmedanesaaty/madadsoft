<?php

namespace App\Filament\App\Resources\CustomerWalletResource\Pages;

use App\Filament\App\Resources\CustomerWalletResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomerWallet extends EditRecord
{
    protected static string $resource = CustomerWalletResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
