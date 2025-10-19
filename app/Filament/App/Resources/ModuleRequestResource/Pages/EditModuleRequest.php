<?php

namespace App\Filament\App\Resources\ModuleRequestResource\Pages;

use App\Filament\App\Resources\ModuleRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditModuleRequest extends EditRecord
{
    protected static string $resource = ModuleRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->status === 'denied'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // إعادة تعيين الحالة إلى pending عند التعديل
        $data['status'] = 'pending';
        $data['admin_notes'] = null;
        
        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم تحديث الطلب وإرساله للمراجعة مرة أخرى';
    }
}
