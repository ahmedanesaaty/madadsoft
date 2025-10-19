<?php

use App\Livewire\Halldetiles;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\WhatsTransferPdfController;

Route::get('/', function () {
    return redirect('/app');

})->name('app');

Route::get('/login', function () { return redirect('/app'); })->name('login');
Route::get('app/org/{entity_id}/hallsys/hall-media/{hall}', Halldetiles::class)->name('hall.media');

Route::get('/app/otp', \App\Livewire\Otp::class)
    ->middleware('web', 'throttle:10')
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

// App logout route for accounts guard (POST)
Route::post('/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('app.logout');



// Filament expects this named route for the app panel user menu
Route::post('/filament/app/logout', function () {
    Auth::guard('accounts')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('filament.app.auth.logout');

Route::get('/whats-transfers/{transfer}/invoice', [WhatsTransferPdfController::class, 'invoice'])
    ->name('whats.transfer.invoice');

Route::get('/whats-transfers/export', [WhatsTransferPdfController::class, 'export'])
    ->name('whats.transfer.export');