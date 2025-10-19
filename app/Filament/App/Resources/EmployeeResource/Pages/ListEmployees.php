<?php

namespace App\Filament\App\Resources\EmployeeResource\Pages;

use App\Filament\App\Resources\EmployeeResource;
use App\Models\EmployeeRole;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->modalHeading('إضافة موظف جديد')
                ->modalWidth('4xl')
                ->mutateFormDataUsing(function (array $data): array {
                    $tenant = filament()->getTenant();
                    $data['entity_id'] = $tenant->id;

                    // Create new role if provided
                    if (!empty($data['new_role_name']) && !empty($data['new_role_display_name']) && !empty($data['new_role_module'])) {
                        $newRole = EmployeeRole::create([
                            'entity_id' => $tenant->id,
                            'name' => $data['new_role_name'],
                            'display_name' => $data['new_role_display_name'],
                            'description' => $data['new_role_description'] ?? null,
                            'module' => $data['new_role_module'],
                            'permissions' => [
                                'view' => $data['new_role_permission_view'] ?? false,
                                'create' => $data['new_role_permission_create'] ?? false,
                                'edit' => $data['new_role_permission_edit'] ?? false,
                                'delete' => $data['new_role_permission_delete'] ?? false,
                            ],
                            'is_active' => true,
                        ]);

                        // Add the new role to employee_roles
                        if (!isset($data['employee_roles'])) {
                            $data['employee_roles'] = [];
                        }
                        $data['employee_roles'][] = ['id' => $newRole->id];
                    }

                    // Remove new_role fields from data
                    unset($data['new_role_name'], $data['new_role_display_name'], $data['new_role_module']);
                    unset($data['new_role_description']);
                    unset($data['new_role_permission_view'], $data['new_role_permission_create']);
                    unset($data['new_role_permission_edit'], $data['new_role_permission_delete']);

                    return $data;
                })
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('تم إضافة الموظف بنجاح')
                        ->body('تم إنشاء حساب الموظف وتعيين الأدوار.')
                ),
        ];
    }
}
