<?php

use App\Http\Controllers\Api\Acount\AcountController;
use App\Http\Controllers\Api\Whats\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\WhatsTransferController;

// require __DIR__.'/tripApi.php';
// Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
Route::get('/transfers/{lastId?}',[WhatsTransferController::class,'index'])->name('whats.transfer');
//Route::post('/transfers',[WhatsTransferController::class,'store'])->name('whats.transfer.post');
Route::put('/update',[WhatsTransferController::class,'update'])->name('whats.transfer.post');

Route::get('/get_contacts',[ContactController::class,'index']);
Route::post('/add_contact',[ContactController::class,'store']);
Route::post('/update_contact/{id}',[ContactController::class,'update']);
Route::post('/delete_contact/{id}',[ContactController::class,'destroy']);
Route::get('/get_contact/{id}',[ContactController::class,'show']);

});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

########################################################### acount#############################################
Route::middleware('auth:sanctum')->group(function () {

  Route::get('/main_account',[AcountController::class,'getMainAcount']);
    Route::get('/branche_account',[AcountController::class,'getBrancheAcount']);
    Route::post('/add_branche_account',[AcountController::class,'addBrancheAcount']);
    Route::post('/update_branche_account/{id}',[AcountController::class,'updateBrancheAcount']);
    Route::post('/delete_branche_account/{id}',[AcountController::class,'deleteBrancheAcount']);
    Route::get('/get_currency',[AcountController::class,'getCurrancy']);
});
#############################################################acount############################################


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cash_sale', [\App\Http\Controllers\Api\Acount\CashSaleController::class, 'index']);
    Route::post('/cash_sale', [\App\Http\Controllers\Api\Acount\CashSaleController::class, 'store']);
    Route::put('/cash_sale/{id}', [\App\Http\Controllers\Api\Acount\CashSaleController::class, 'update']);
    Route::delete('/cash_sale/{id}', [\App\Http\Controllers\Api\Acount\CashSaleController::class, 'destroy']);
});
