<?php
namespace App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Permission;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;
    protected array $permissions = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->permissions = $data['permissions'] ?? [];
        unset($data['permissions']);
        return $data;
    }

    protected function afterSave(): void
    {
        $role = $this->record;
        $names = collect($this->permissions ?? [])->filter(fn($v)=>$v)->keys()->all();
        $perms = Permission::whereIn('name',$names)->get();
        $role->syncPermissions($perms);
    }
}
