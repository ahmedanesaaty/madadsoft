<?php
function ms($t){return (int)round((microtime(true)-$t)*1000);}
$t=microtime(true); require __DIR__.'/../vendor/autoload.php'; $autoload=ms($t);
$t=microtime(true); $app=require __DIR__.'/../bootstrap/app.php'; $boot=ms($t);
$t=microtime(true); $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); $kboot=ms($t);
use Illuminate\Http\Request;
$t=microtime(true);
$req = Request::create('/_probe/ping-laravel','GET');
$res = $app->make(Illuminate\Contracts\Http\Kernel::class)->handle($req);
$handle=ms($t);
header('Content-Type: text/plain; charset=utf-8');
echo "autoload_ms=$autoload\nbootstrap_ms=$boot\nkernel_boot_ms=$kboot\nhandle_ms=$handle\n";
