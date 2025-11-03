<?php

namespace App\Filament\App\Resources\TblTargatResource\Pages;

use App\Filament\App\Resources\TblTargatResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTblTargats extends ManageRecords
{
    protected static string $resource = TblTargatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة')
                ->mutateFormDataUsing(function (array $data): array {
                    // لو كافة الحسابات → اسم الحساب NULL
                    if (!empty($data['all_accounts'])) {
                        $data['targatname'] = null;
                    }
                    // لو كافة العملات → العملة NULL
                    if (!empty($data['all_currencies'])) {
                        $data['currency'] = null;
                    }
                    return $data;
                }),
        ];
    }
}
