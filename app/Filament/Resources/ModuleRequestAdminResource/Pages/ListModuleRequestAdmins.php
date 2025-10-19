<?php

namespace App\Filament\Resources\ModuleRequestAdminResource\Pages;

use App\Filament\Resources\ModuleRequestAdminResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListModuleRequestAdmins extends ListRecords
{
    protected static string $resource = ModuleRequestAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // لا نحتاج إنشاء طلبات من هنا، الطلبات تأتي من المستخدمين
        ];
    }
}
