<?php

namespace App\Filament\App\Resources\Accounting\CategoryResource\Pages;

use App\Filament\App\Resources\Accounting\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCategory extends ViewRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
