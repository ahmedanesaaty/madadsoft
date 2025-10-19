<?php

namespace App\Console\Commands;

use App\Services\WhatsProvider;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestWhatsappConnection extends Command
{
    protected $signature = 'whatsapp:test-connection {--url=} {--secret=}';
    protected $description = 'اختبار الاتصال بسيرفر الواتساب';

    public function handle()
    {
        $this->info('🔍 اختبار الاتصال بسيرفر الواتساب...');
        
        $url = $this->option('url') ?: config('whats.provider.base_url');
        $secret = $this->option('secret') ?: config('whats.provider.jwt_secret');
        
        $this->info("📡 الرابط: {$url}");
        $this->info("🔑 المفتاح السري: " . (empty($secret) ? 'غير محدد' : 'محدد'));
        
        if (empty($url)) {
            $this->error('❌ خطأ: لم يتم تحديد رابط السيرفر');
            $this->info('💡 استخدم: php artisan whatsapp:test-connection --url=http://192.168.0.102:3331');
            return 1;
        }
        
        try {
            $provider = new WhatsProvider($url, $secret);
            
            // اختبار الاتصال الأساسي
            $this->info('🔄 اختبار الاتصال الأساسي...');
            
            $testUrl = rtrim($url, '/') . '/api/sessions';
            $this->info("🌐 رابط الاختبار: {$testUrl}");
            
            $response = \Http::timeout(10)->get($testUrl);
            
            if ($response->successful()) {
                $this->info('✅ الاتصال بالسيرفر ناجح!');
                $this->info("📊 رمز الاستجابة: {$response->status()}");
                
                $data = $response->json();
                if ($data) {
                    $this->info('📋 بيانات الاستجابة:');
                    $this->line(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                }
            } else {
                $this->warn("⚠️  رمز الاستجابة: {$response->status()}");
                $this->warn("📝 الاستجابة: {$response->body()}");
            }
            
            // اختبار إنشاء جلسة تجريبية
            $this->info('🔄 اختبار إنشاء جلسة تجريبية...');
            
            $entityNum = 1;
            $waNum = 1;
            $sessionName = $provider->sessionName($entityNum, $waNum);
            $token = $provider->token($waNum, $entityNum, $sessionName);
            
            $this->info("📝 اسم الجلسة: {$sessionName}");
            $this->info("🎫 الرمز المميز: " . substr($token, 0, 20) . '...');
            
            $sessionResult = $provider->createSession('e_'.$entityNum, 'wa_'.$waNum, $sessionName, $token);
            
            $this->info('📊 نتيجة إنشاء الجلسة:');
            $this->line(json_encode($sessionResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            // اختبار حالة الجلسة
            $this->info('🔄 اختبار حالة الجلسة...');
            $status = $provider->status($sessionName, $token);
            $normalizedStatus = $provider->normalizedStatus($sessionName, $token);
            
            $this->info("📊 الحالة الخام: {$status}");
            $this->info("📊 الحالة المعيارية: {$normalizedStatus}");
            
            // اختبار QR إذا كان متاحاً
            if ($normalizedStatus === 'QR_READY') {
                $this->info('🔄 اختبار جلب QR...');
                $qrData = $provider->qr($sessionName, $token);
                
                if (isset($qrData['png']) && $qrData['png']) {
                    $this->info('✅ QR متاح!');
                } else {
                    $this->warn('⚠️  QR غير متاح');
                }
            }
            
            $this->info('🎉 انتهى الاختبار بنجاح!');
            return 0;
            
        } catch (\Throwable $e) {
            $this->error('❌ خطأ في الاختبار: ' . $e->getMessage());
            $this->error('📍 الملف: ' . $e->getFile() . ':' . $e->getLine());
            
            Log::error('WhatsApp connection test failed', [
                'url' => $url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
    }
}
