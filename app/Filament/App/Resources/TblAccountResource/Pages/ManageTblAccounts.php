<?php

namespace App\Filament\App\Resources\TblAccountResource\Pages;

use App\Filament\App\Resources\TblAccountResource;
use Filament\Resources\Pages\ManageRecords;

class ManageTblAccounts extends ManageRecords
{
    protected static string $resource = TblAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // نستخدم الـ headerActions المعرف في الـ Resource نفسه
        ];
    }
}
