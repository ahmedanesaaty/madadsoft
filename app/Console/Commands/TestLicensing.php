<?php

namespace App\Console\Commands;

use App\Models\ModuleRequest;
use App\Models\Accounts\Entity;
use App\Enums\SystemModule;
use Illuminate\Console\Command;

class TestLicensing extends Command
{
    protected $signature = 'test:licensing';
    protected $description = 'Test the licensing system by creating sample data';

    public function handle()
    {
        // إنشاء كيان تجريبي
        $entity = Entity::firstOrCreate([
            'name' => 'شركة تجريبية'
        ], [
            'currency_id' => 1,
            'year_start' => date('Y'),
        ]);

        // إنشاء طلب ترخيص تجريبي
        $request = ModuleRequest::firstOrCreate([
            'entity_id' => $entity->id,
            'module' => SystemModule::WHATSAPP_TRANSFERS->value,
        ], [
            'reason' => 'نحتاج نظام حوالات الواتساب لإدارة عمليات التحويل',
            'status' => 'pending',
        ]);

        $this->info("تم إنشاء البيانات التجريبية:");
        $this->line("الكيان: {$entity->name} (ID: {$entity->id})");
        $this->line("الطلب: {$request->module->getLabel()} - {$request->status}");
        
        return 0;
    }
}
