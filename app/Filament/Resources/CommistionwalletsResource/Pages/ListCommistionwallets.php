<?php

namespace App\Filament\Resources\CommistionwalletsResource\Pages;

use App\Filament\Resources\CommistionwalletsResource;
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
