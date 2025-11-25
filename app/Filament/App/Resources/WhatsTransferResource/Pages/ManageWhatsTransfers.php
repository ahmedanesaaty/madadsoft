<?php

namespace App\Filament\App\Resources\WhatsTransferResource\Pages;

use App\Filament\App\Resources\WhatsTransferResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions;

class ManageWhatsTransfers extends ManageRecords
{
    protected static string $resource = WhatsTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة حوالة')
                ->modalHeading('إضافة حوالة')
                ->modalSubmitActionLabel('حفظ')
                ->modalCancelActionLabel('إغلاق')
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['commission_deducted'])) {
                        $data['commission_amount'] = null;
                    }
                    return $data;
                }),
        ];
    }
}
