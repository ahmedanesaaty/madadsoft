<?php

namespace App\Filament\App\Resources\EmployeeRoleResource\Pages;

use App\Filament\App\Resources\EmployeeRoleResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateEmployeeRole extends CreateRecord
{
    protected static string $resource = EmployeeRoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = filament()->getTenant();
        $data['entity_id'] = $tenant->id;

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

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('employee.role.notifications.created'))
            ->body(__('employee.role.notifications.created'));
    }
}

