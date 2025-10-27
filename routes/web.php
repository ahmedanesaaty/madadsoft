<?php

use App\Livewire\Halldetiles;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\WhatsTransferPdfController;

Route::get('/', function () {
    return redirect('/app');
})->name('app');

Route::get('/login', function () {
    return redirect('/app');
})->name('login');

Route::get('app/org/{entity_id}/hallsys/hall-media/{hall}', Halldetiles::class)->name('hall.media');

Route::get('/app/otp', \App\Livewire\Otp::class)
    ->middleware(['web', 'throttle:10'])
    ->name('app.otp');

// Language switch
Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['ar', 'en'])) {
        abort(404);
    }
    Session::put('locale', $locale);
    App::setLocale($locale);
    return back();
})->name('lang.switch');

// App logout (accept GET & POST لتجنب 405)
Route::match(['GET', 'POST'], '/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('app.logout');

// Filament expects this named route for the app panel user menu (قبول GET & POST)
Route::match(['GET', 'POST'], '/filament/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('filament.app.auth.logout');

Route::get('/whats-transfers/{transfer}/invoice', [WhatsTransferPdfController::class, 'invoice'])
    ->name('whats.transfer.invoice');

Route::get('/whats-transfers/export', [WhatsTransferPdfController::class, 'export'])
    ->name('whats.transfer.export');

// تشخيص قاعدة البيانات (اختياري) — مسار واحد فقط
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
