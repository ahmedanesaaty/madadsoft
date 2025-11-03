<?php

namespace App\Filament\Clusters\ChargeSys\Resources\CompanyUserResource\Pages;

use App\Filament\Clusters\ChargeSys\Resources\CompanyUserResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCompanyUser extends CreateRecord
{
    protected static string $resource = CompanyUserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // ربط بالسياق الحالي (كيان الشركة)
        $data['entity_id'] = Filament::getTenant()?->id ?? Auth::user()?->entity_id;

        // لا حاجة لأي معالجة إضافية؛ لدينا username + password فقط
        return $data;
    }
}
