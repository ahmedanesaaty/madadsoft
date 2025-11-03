<?php

namespace App\Filament\App\Resources\EmployeeRoleResource\Pages;

use App\Filament\App\Resources\EmployeeRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditEmployeeRole extends EditRecord
{
    protected static string $resource = EmployeeRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ensure permissions structure exists
        if (!isset($data['permissions']) || empty($data['permissions'])) {
            $data['permissions'] = [
                'view' => false,
                'create' => false,
                'edit' => false,
                'delete' => false,
            ];
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('employee.role.notifications.updated'))
            ->body(__('employee.role.notifications.updated'));
    }
}

