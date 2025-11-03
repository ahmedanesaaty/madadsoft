<?php

namespace App\Filament\Resources\CitysResource\Pages;

use App\Filament\Resources\CitysResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCitys extends ListRecords
{
    protected static string $resource = CitysResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
