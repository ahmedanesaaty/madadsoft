<?php
function ms($t){ return (int)round((microtime(true)-$t)*1000); }

$t=microtime(true); require 'vendor/autoload.php'; echo "autoload_ms=".ms($t).PHP_EOL;
$t=microtime(true); $app=require 'bootstrap/app.php'; echo "bootstrap_ms=".ms($t).PHP_EOL;

/* بوت الكيرنل (يتأثر بـ config:cache و route:cache) */
$t=microtime(true); $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo "kernel_boot_ms=".ms($t).PHP_EOL;

/* طلب Laravel بسيط (بدون DB ثقيل) */
use Illuminate\Http\Request;
$t=microtime(true);
$req = Request::create('/_probe/ping-laravel','GET');
$res = $app->make(Illuminate\Contracts\Http\Kernel::class)->handle($req);
echo "handle_ms=".ms($t).PHP_EOL;

/* لقطات إضافية اختيارية */
echo "memory_peak_mb=".(int)(memory_get_peak_usage(true)/1048576).PHP_EOL;
