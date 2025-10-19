<?php

namespace App\Filament\App\Resources\ModuleRequestResource\Pages;

use App\Filament\App\Resources\ModuleRequestResource;
use App\Models\ModuleRequest;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateModuleRequest extends CreateRecord
{
    protected static string $resource = ModuleRequestResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['entity_id'] = filament()->getTenant()->id;
        $data['status'] = 'pending';
        
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        // تحقق من عدم وجود طلب مسبق لنفس النظام
        $existing = ModuleRequest::where('entity_id', $data['entity_id'])
            ->where('module', $data['module'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();
            
        if ($existing) {
            $this->halt();
            $this->addError('module', 'لديك طلب مسبق لهذا النظام');
            return new ModuleRequest();
        }

        return static::getModel()::create($data);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إرسال طلبك بنجاح! سيتم مراجعته من قبل الإدارة.';
    }
}
