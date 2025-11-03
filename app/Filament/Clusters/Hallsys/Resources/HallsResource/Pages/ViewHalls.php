<?php

namespace App\Filament\Clusters\Hallsys\Resources\HallsResource\Pages;

use App\Filament\Clusters\Hallsys\Resources\HallsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;

class ViewHalls extends ViewRecord
{
    protected static string $resource = HallsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
