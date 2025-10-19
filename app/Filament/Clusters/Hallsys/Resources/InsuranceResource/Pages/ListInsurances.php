<?php

// namespace App\Filament\Clusters\Hallsys\Resources;
namespace App\Filament\Clusters\Hallsys\Resources\InsuranceResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\InsuranceResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions;

class ListInsurances extends ListRecords
{
    protected static string $resource = InsuranceResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
