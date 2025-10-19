<?php

namespace App\Filament\Resources\ModuleRequestAdminResource\Pages;

use App\Filament\Resources\ModuleRequestAdminResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditModuleRequestAdmin extends EditRecord
{
    protected static string $resource = ModuleRequestAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // إضافة معرف المستخدم الذي وافق على الطلب
        if ($data['status'] === 'approved' && !$data['approved_by']) {
            $data['approved_by'] = auth()->id();
        }

        // تحديد تاريخ البدء إذا لم يكن محدداً
        if ($data['status'] === 'approved' && !$data['starts_at']) {
            $data['starts_at'] = now();
        }

        // حساب تاريخ الانتهاء إذا كانت المدة محددة
        if (isset($data['duration']) && $data['duration'] !== 'unlimited') {
            $startsAt = $data['starts_at'] ? \Carbon\Carbon::parse($data['starts_at']) : now();
            
            $data['expires_at'] = match($data['duration']) {
                '1d' => $startsAt->clone()->addDay(),
                '7d' => $startsAt->clone()->addDays(7),
                '1m' => $startsAt->clone()->addMonth(),
                '3m' => $startsAt->clone()->addMonths(3),
                '6m' => $startsAt->clone()->addMonths(6),
                '1y' => $startsAt->clone()->addYear(),
                default => null,
            };
        }

        // إزالة المدة من البيانات لأنها ليست عمود في قاعدة البيانات
        unset($data['duration']);

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}
