<?php

namespace App\Console\Commands;

use App\Models\ModuleRequest;
use App\Models\User;
use Illuminate\Console\Command;

class ApproveRequest extends Command
{
    protected $signature = 'test:approve {id}';
    protected $description = 'Approve a module request for testing';

    public function handle()
    {
        $id = $this->argument('id');
        
        $request = ModuleRequest::find($id);
        if (!$request) {
            $this->error("Request not found!");
            return 1;
        }

        // إنشاء أدمن إذا لم يوجد
        $admin = User::first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@madadsoft.com',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]);
        }

        // الموافقة على الطلب
        $request->update([
            'status' => 'approved',
            'starts_at' => now(),
            'expires_at' => now()->addYear(),
            'approved_by' => $admin->id,
            'admin_notes' => 'تم الترخيص لمدة سنة',
        ]);

        $this->info("تم ترخيص الطلب بنجاح!");
        $this->line("النظام: {$request->module->getLabel()}");
        $this->line("الشركة: {$request->entity->name}");
        $this->line("ينتهي في: {$request->expires_at->format('Y-m-d')}");
        
        return 0;
    }
}
