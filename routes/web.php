<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Livewire\Halldetiles;
use App\Http\Controllers\WhatsTransferPdfController;

Route::get('/', fn () => redirect('/app'))->name('app');
Route::get('/login', fn () => redirect('/app'))->name('login');

Route::get('app/org/{entity_id}/hallsys/hall-media/{hall}', Halldetiles::class)
    ->name('hall.media');

Route::get('/app/otp', \App\Livewire\Otp::class)
    ->middleware(['web', 'throttle:10'])
    ->name('app.otp');

/* تغيير اللغة */
Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['ar', 'en'])) abort(404);
    Session::put('locale', $locale);
    App::setLocale($locale);
    return back();
})->name('lang.switch');

/* تسجيل الخروج - التطبيق */
Route::match(['GET', 'POST'], '/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('app.logout');

/* تسجيل الخروج - Filament */
Route::match(['GET', 'POST'], '/filament/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('app.logout.custom');

/* فواتير وتحميلات WhatsTransfer */
Route::get('/whats-transfers/{transfer}/invoice', [WhatsTransferPdfController::class, 'invoice'])
    ->name('whats.transfer.invoice');
Route::get('/whats-transfers/export', [WhatsTransferPdfController::class, 'export'])
    ->name('whats.transfer.export');

/* تشخيص قاعدة البيانات (اختياري) */
Route::get('/_diag/db', function () {
    $s = microtime(true);
    try {
        DB::connection()->getPdo();
        $t1 = microtime(true) - $s;
        DB::select('select 1');
        $t2 = microtime(true) - $s - $t1;

        return response()->json([
            'connect_s' => round($t1, 3),
            'select1_s' => round($t2, 3),
            'driver'    => config('database.default'),
        ], 200);
    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->middleware('auth:accounts');

/* مسارات فحص وبروب */
Route::get('/_probe/api', fn() => response()->json(['ok' => true, 'session_driver' => config('session.driver')]));
Route::get('/_probe/ping-db', function () { DB::select('SELECT 1'); return response('DB:OK', 200); });
Route::get('/_probe/ping-laravel', fn() => response('OK', 200));

/* فحص المفتاح APP_KEY من الويب (أزِلْه لاحقًا) */
Route::get('/debug/app-key', function () {
    return config('app.key') ? 'APP_KEY:OK' : 'APP_KEY:EMPTY';
});
