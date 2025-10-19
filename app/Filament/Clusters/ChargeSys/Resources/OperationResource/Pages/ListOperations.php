<?php

namespace App\Filament\Clusters\ChargeSys\Resources\OperationResource\Pages;

use App\Filament\Clusters\ChargeSys\Resources\OperationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOperations extends ListRecords
{
    protected static string $resource = OperationResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
