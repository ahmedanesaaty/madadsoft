<?php

// namespace App\Filament\Clusters\Hallsys\Resources\InsuranceResource\Pages;
namespace App\Filament\Clusters\Hallsys\Resources\InsuranceResource\Pages;

// use App\Filament\Clusters\Hallsys\Resources\InsuranceResource;
use App\Filament\Clusters\Hallsys\Resources\InsuranceResource;

use Filament\Resources\Pages\EditRecord;
use Filament\Pages\Actions;

class EditInsurance extends EditRecord
{
    protected static string $resource = InsuranceResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
