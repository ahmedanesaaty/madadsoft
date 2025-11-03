<?php

namespace App\Filament\App\Resources\Accounting\ReportingPeriodResource\Pages;

use App\Filament\App\Resources\Accounting\ReportingPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageReportingPeriods extends ManageRecords
{
    protected static string $resource = ReportingPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->createAnother(false),
        ];
    }
}
