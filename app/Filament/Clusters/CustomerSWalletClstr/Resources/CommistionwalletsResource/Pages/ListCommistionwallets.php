<?php

namespace App\Filament\Clusters\CustomerSWalletClstr\Resources\CommistionwalletsResource\Pages;

use App\Filament\Clusters\CustomerSWalletClstr\Resources\CommistionwalletsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCommistionwallets extends ListRecords
{
    protected static string $resource = CommistionwalletsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
