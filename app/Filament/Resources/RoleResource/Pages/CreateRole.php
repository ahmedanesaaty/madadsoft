<?php
namespace App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Permission;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;
    protected array $permissions = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->permissions = $data['permissions'] ?? [];
        unset($data['permissions']);
        return $data;
    }

    protected function afterCreate(): void
    {
        $role = $this->record;
        $names = collect($this->permissions ?? [])->filter(fn($v)=>$v)->keys()->all();
        $perms = Permission::whereIn('name',$names)->get();
        $role->syncPermissions($perms);
    }
}
