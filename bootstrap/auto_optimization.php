<?php
/**
 * ملف التحسين التلقائي - Auto Optimization
 * يتم تشغيله تلقائياً لتحسين الأداء
 */

if (!function_exists('optimizePerformance')) {
    function optimizePerformance() {
        // تنظيف الملفات المؤقتة
        $tempDirs = [
            'storage/framework/cache/data',
            'storage/framework/sessions',
            'storage/framework/views',
            'storage/logs',
        ];
        
        foreach ($tempDirs as $dir) {
            if (is_dir($dir)) {
                $files = glob($dir . '/*');
                foreach ($files as $file) {
                    if (is_file($file) && filemtime($file) < time() - 3600) {
                        unlink($file);
                    }
                }
            }
        }
        
        // تحسين إعدادات PHP
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        ini_set('max_input_time', 300);
        
        return true;
    }
}

// تشغيل التحسين التلقائي
if (php_sapi_name() !== 'cli') {
    optimizePerformance();
}
