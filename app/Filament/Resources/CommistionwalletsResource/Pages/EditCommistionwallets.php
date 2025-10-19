<?php

namespace App\Filament\Resources\CommistionwalletsResource\Pages;

use App\Filament\Resources\CommistionwalletsResource;
// use App\Filament\Resources\Resources\CommistionwalletsResource as ResourcesCommistionwalletsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommistionwallets extends EditRecord
{
    protected static string $resource = CommistionwalletsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
