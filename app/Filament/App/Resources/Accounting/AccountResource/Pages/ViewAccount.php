<?php

namespace App\Filament\App\Resources\Accounting\AccountResource\Pages;

use App\Filament\App\Resources\Accounting\AccountResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Traits\HasSubNavigation;
class ViewAccount extends ViewRecord
{
    use HasSubNavigation;
    protected static string $resource = AccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
    
}
