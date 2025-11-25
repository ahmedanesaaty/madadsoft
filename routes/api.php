<?php


use App\Http\Controllers\AutthController as SiteAuthController;         
use App\Http\Controllers\Whatsapp\WhatsCrudController;
use App\Http\Controllers\Api\PasswordChangeController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Whatsapp\ExpressionAliasApiController;

use App\Http\Controllers\TenantController;

use App\Http\Controllers\TblTargatApiController;



use App\Http\Controllers\Whatsapp\WhatsSessionApiController;

use App\Http\Controllers\CurrencyApiController;
use App\Http\Middleware\Inbound\MaxBodySize;
use App\Http\Middleware\Inbound\RequireJsonContentType;
use App\Http\Middleware\Inbound\ParseJsonBody;
use App\Http\Middleware\Inbound\CheckTimestampSkew;
use App\Http\Middleware\Inbound\VerifySignature;
use App\Http\Middleware\Inbound\ValidateSchema;
use App\Http\Middleware\Inbound\IdempotencyGate;
use App\Http\Controllers\Whatsapp\WaRelayController;

use App\Http\Controllers\Whatsapp\SmsMessageApiController;
use App\Http\Controllers\HR\EmployeeCrudController;

use App\Http\Controllers\Billing\CurrencyCommissionCrudController;

use App\Http\Controllers\Billing\CurrencyRateCrudController;
use App\Http\Controllers\Licensing\ModuleRequestCrudController;



use App\Http\Controllers\Api\SmsAccountApiController;
use App\Http\Controllers\Inbound\SmsIngestController;


use App\Http\Controllers\Api\TblTargatSmsController;

use App\Http\Controllers\Api\TblCurrencySmsController;
use App\Http\Controllers\Inbound\WhatsappIngestController;
use App\Http\Controllers\TblAccountApiController;


use App\Http\Controllers\Api\AdminAuthApiController;


use App\Http\Controllers\Api\AccountAdminApiController;


Route::middleware('auth:sanctum')->group(function () {

    Route::get(   '/admin/accounts',              [AccountAdminApiController::class, 'index']);
    Route::post(  '/admin/accounts',              [AccountAdminApiController::class, 'store']);
    Route::get(   '/admin/accounts/{id}',         [AccountAdminApiController::class, 'show']);
    Route::put(   '/admin/accounts/{id}',         [AccountAdminApiController::class, 'update']);
    Route::delete('/admin/accounts/{id}',         [AccountAdminApiController::class, 'destroy']);

   
    Route::post('/admin/accounts/{id}/link-entity',      [AccountAdminApiController::class, 'linkEntity']);
    Route::post('/admin/accounts/{id}/change-password',  [AccountAdminApiController::class, 'changePassword']);
    Route::post('/admin/accounts/{id}/request-module',   [AccountAdminApiController::class, 'requestModule']);
});


Route::post('/admin/register', [AdminAuthApiController::class, 'register']); // 👈 جديد
Route::post('/admin/login',    [AdminAuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/me',     [AdminAuthApiController::class, 'me']);
    Route::post('/admin/logout',[AdminAuthApiController::class, 'logout']);
});


Route::middleware('auth:sanctum')
    ->prefix('auth')
    ->group(function () {
        // الحسابات
        Route::get('accounts',        [TblAccountApiController::class, 'index']);
        Route::get('accounts/select', [TblAccountApiController::class, 'select']);
        Route::get('accounts/{id}',   [TblAccountApiController::class, 'show']);
        Route::post('accounts',       [TblAccountApiController::class, 'store']);
        Route::put('accounts/{id}',   [TblAccountApiController::class, 'update']);
        Route::delete('accounts/{id}',[TblAccountApiController::class, 'destroy']);
    });


Route::middleware('auth:sanctum')->prefix('phon')->group(function () {
    Route::get   ('/sms-rules',          [TblCurrencySmsController::class, 'index']);
    Route::post  ('/sms-rules',          [TblCurrencySmsController::class, 'store']);
    Route::put   ('/sms-rules/{rule}',   [TblCurrencySmsController::class, 'update']);
    Route::delete('/sms-rules/{rule}',   [TblCurrencySmsController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->group(function () {
    // ... باقي الروتات ...

    Route::get   ('/phon/sms-targets',           [TblTargatSmsController::class, 'index']);
    Route::post  ('/phon/sms-targets',           [TblTargatSmsController::class, 'store']);
    Route::put   ('/phon/sms-targets/{rule}',    [TblTargatSmsController::class, 'update']);
    Route::delete('/phon/sms-targets/{rule}',    [TblTargatSmsController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get   ('/sms-accounts',            [SmsAccountApiController::class, 'index']);
    Route::get   ('/sms-accounts/{id}',       [SmsAccountApiController::class, 'show'])->whereNumber('id');
    Route::post  ('/sms-accounts',            [SmsAccountApiController::class, 'store']);
    Route::patch ('/sms-accounts/{id}',       [SmsAccountApiController::class, 'update'])->whereNumber('id');
    Route::delete('/sms-accounts/{id}',       [SmsAccountApiController::class, 'destroy'])->whereNumber('id');
});



      Route::post('phon/login', [TenantController::class, 'login'])
    ->name('api.auth.login')
    ->middleware('throttle:60,1');

Route::post('auth/register',   [TenantController::class, 'register'])->middleware('throttle:30,1');
Route::post('auth/verify-otp', [TenantController::class, 'verifyOtp'])->middleware('throttle:60,1');
 Route::post('auth/logout', [TenantController::class, 'logout']);
        Route::post('tenants',     [TenantController::class, 'createCompany']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get ('/module-requests',         [ModuleRequestCrudController::class, 'index']);   // جلب/تحقق
    Route::post('/module-requests',         [ModuleRequestCrudController::class, 'store']);   // إضافة
    Route::get ('/module-requests/options', [ModuleRequestCrudController::class, 'options']); // اختياري: خيارات
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get   ('/rates',       [CurrencyRateCrudController::class, 'index']);   // جلب
    Route::post  ('/rates',       [CurrencyRateCrudController::class, 'store']);   // إضافة
    Route::put   ('/rates/{id}',  [CurrencyRateCrudController::class, 'update']);  // تعديل
    Route::patch ('/rates/{id}',  [CurrencyRateCrudController::class, 'update']);  // تعديل
    Route::delete('/rates/{id}',  [CurrencyRateCrudController::class, 'destroy']); // حذف
});



Route::middleware('auth:sanctum')->group(function () {
    Route::get   ('/currency-commission',        [CurrencyCommissionCrudController::class, 'index']);
    Route::get   ('/currency-commission/{id}',   [CurrencyCommissionCrudController::class, 'show'])->whereNumber('id');
    Route::post  ('/currency-commission',        [CurrencyCommissionCrudController::class, 'store']);
    Route::match (['put','patch'], '/currency-commission/{id}', [CurrencyCommissionCrudController::class, 'update'])->whereNumber('id');
    Route::delete('/currency-commission/{id}',   [CurrencyCommissionCrudController::class, 'destroy'])->whereNumber('id');
});


Route::middleware(['auth:sanctum'])->prefix('hr')->group(function () {
    Route::get   ('/employees',        [EmployeeCrudController::class, 'index']);
    Route::get   ('/employees/{id}',   [EmployeeCrudController::class, 'show']);
    Route::post  ('/employees',        [EmployeeCrudController::class, 'store']);
    Route::put   ('/employees/{id}',   [EmployeeCrudController::class, 'update']);
    Route::patch ('/employees/{id}',   [EmployeeCrudController::class, 'update']);
    Route::delete('/employees/{id}',   [EmployeeCrudController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->prefix('auth/wa')->group(function () {
    Route::get(   '/sms',        [SmsMessageApiController::class, 'index']);
    Route::get(   '/sms/{id}',   [SmsMessageApiController::class, 'show']);
    Route::post(  '/sms',        [SmsMessageApiController::class, 'store']);
    Route::match(['put','patch'], '/sms/{id}', [SmsMessageApiController::class, 'update']);
    Route::delete('/sms/{id}',   [SmsMessageApiController::class, 'destroy']);
});






Route::post('reply', [WaRelayController::class, 'reply']);

Route::post   ('sessions',                         [WaRelayController::class, 'store']);
Route::get    ('sessions/{session}/status',        [WaRelayController::class, 'status']);
Route::get    ('sessions/{session}/qr',            [WaRelayController::class, 'qr']);
Route::get    ('sessions/{session}/groups',        [WaRelayController::class, 'groups']);
Route::get    ('sessions/{session}/group-members', [WaRelayController::class, 'groupMembers']);
Route::delete ('sessions/{session}',               [WaRelayController::class, 'destroy']);
Route::post('reply-by-chat', [WaRelayController::class, 'replyByChat']);


Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    // Currencies CRUD
    Route::get   ('currencies',          [CurrencyApiController::class, 'index']);
    Route::get   ('currencies/select',   [CurrencyApiController::class, 'select']);
    Route::get   ('currencies/{id}',     [CurrencyApiController::class, 'show']);
    Route::post  ('currencies',          [CurrencyApiController::class, 'store']);
    Route::match (['put','patch'], 'currencies/{id}', [CurrencyApiController::class, 'update']);
    Route::delete('currencies/{id}',     [CurrencyApiController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->prefix('auth/wa')->group(function () {
    Route::post  ('sessions',      [WhatsSessionApiController::class, 'store']);   // إضافة
    Route::delete('sessions/{id}', [WhatsSessionApiController::class, 'destroy']); // حذف
});




Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::get('comparison-types',          [TblTargatApiController::class, 'comparisonTypes']);
    Route::get('comparison-types/options',  [TblTargatApiController::class, 'comparisonTypeOptions']);
    Route::get('comparison-types/select',   [TblTargatApiController::class, 'comparisonTypeSelect']);

    Route::get('currency-options',          [TblTargatApiController::class, 'currencyOptions']);
    Route::get('account-options',           [TblTargatApiController::class, 'accountOptions']);
    Route::get('groups',                    [TblTargatApiController::class, 'groups']);

    Route::get   ('targats',      [TblTargatApiController::class, 'index']);
    Route::get   ('targats/{id}', [TblTargatApiController::class, 'show']);
    Route::post  ('targats',      [TblTargatApiController::class, 'store']);
    Route::patch ('targats/{id}', [TblTargatApiController::class, 'update']);
    Route::put   ('targats/{id}', [TblTargatApiController::class, 'update']);
    Route::delete('targats/{id}', [TblTargatApiController::class, 'destroy']);

    // Debug (اختياري)
    Route::get('_whoami',         [TblTargatApiController::class, 'whoAmI']);
    Route::get('_scan_entities',  [TblTargatApiController::class, 'scanEntities']);
});

Route::middleware('auth:sanctum')->prefix('auth/wa')->group(function () {
    // Expression Aliases CRUD
    Route::get('aliases',          [ExpressionAliasApiController::class, 'index']);   // جلب مع فلترة/بحث وتصفّح
    Route::get('aliases/{id}',     [ExpressionAliasApiController::class, 'show']);    // جلب عنصر واحد
    Route::post('aliases',         [ExpressionAliasApiController::class, 'store']);   // إضافة
    Route::put('aliases/{id}',     [ExpressionAliasApiController::class, 'update']);  // تعديل
    Route::patch('aliases/{id}',   [ExpressionAliasApiController::class, 'update']);  // تعديل جزئي
    Route::delete('aliases/{id}',  [ExpressionAliasApiController::class, 'destroy']); // حذف
});


Route::middleware('auth:sanctum')->prefix('auth/wa')->group(function () {
    // Groups
    Route::get('groups',          [WhatsCrudController::class, 'groupsIndex']);
    Route::get('groups/{id}',     [WhatsCrudController::class, 'groupsShow']);
    Route::post('groups',         [WhatsCrudController::class, 'groupsStore']);
    Route::put('groups/{id}',     [WhatsCrudController::class, 'groupsUpdate']);
    Route::patch('groups/{id}',   [WhatsCrudController::class, 'groupsUpdate']);
    Route::delete('groups/{id}',  [WhatsCrudController::class, 'groupsDestroy']);

    // Members
    Route::get('groups/{group}/members', [WhatsCrudController::class, 'membersIndex']);
    Route::post('groups/{group}/members',[WhatsCrudController::class, 'membersStore']);
    Route::get('members/{id}',           [WhatsCrudController::class, 'membersShow']);
    Route::put('members/{id}',           [WhatsCrudController::class, 'membersUpdate']);
    Route::patch('members/{id}',         [WhatsCrudController::class, 'membersUpdate']);
    Route::delete('members/{id}',        [WhatsCrudController::class, 'membersDestroy']);
});



Route::prefix('v1')->group(function () {
 
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me',      [TenantController::class, 'me']);

    });
});


Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {



    Route::post('/whats-jwt', [SiteAuthController::class, 'issueWhatsJwt'])
    ->middleware('auth:sanctum');
    
    Route::post('/whats', [SiteAuthController::class, 'storeWhatsContact'])
        ->middleware('auth:sanctum');

            Route::match(['put','patch'], '/whats/{id}', [SiteAuthController::class, 'updateWhatsContact'])
        ->whereNumber('id')
        ->middleware('auth:sanctum');

          Route::delete('/whats/{id}', [SiteAuthController::class, 'deleteWhatsContact'])
        ->whereNumber('id')
        ->middleware('auth:sanctum');

    Route::get('/whats', [SiteAuthController::class, 'listWhatsContacts'])
        ->middleware('auth:sanctum');


    Route::get('/profile', [SiteAuthController::class, 'profile'])
        ->middleware('auth:sanctum');

    // Password Change API Routes
    Route::prefix('password')->middleware('auth:sanctum')->group(function () {
        Route::post('/change', [PasswordChangeController::class, 'changePassword']);
        Route::post('/verify', [PasswordChangeController::class, 'verifyCurrentPassword']);
        Route::get('/user-info', [PasswordChangeController::class, 'getUserInfo']);
    });



   Route::post('/transfers', [SiteAuthController::class, 'createTransferDirect'])
    ->middleware('auth:sanctum');

        Route::delete('/transfers/{id}', [SiteAuthController::class, 'deleteTransferStrict'])
    ->whereNumber('id')
    ->middleware('auth:sanctum');

    
Route::get('/transfers/{status?}', [SiteAuthController::class, 'myIncomingTransfers'])
    ->whereNumber('status')              // إن وُجدت الحالة تكون رقم
    ->where('status', '^(0|1)$')         // نقيّدها بـ 0 أو 1 فقط عند وجودها
    ->middleware('auth:sanctum');


    Route::post('/login', [SiteAuthController::class, 'login']);   // ← هذا هو تسجيل الدخول الصحيح
    Route::post('/device-login', [SiteAuthController::class, 'deviceLogin']); // تسجيل دخول مع ترخيص جهاز
    Route::get('/license-status', [SiteAuthController::class, 'licenseStatus'])->middleware('auth:sanctum');

    // Logout via Sanctum for site API
    Route::post('/logout', [SiteAuthController::class, 'logout'])
        ->middleware('auth:sanctum');



    Route::match(['put','patch'], '/transfers/{id}', [SiteAuthController::class, 'updateTransferStrict'])
        ->whereNumber('id')
        ->middleware('auth:sanctum');
    // app/org/{entity_id}
});




$ingestMiddlewares = [
    MaxBodySize::class,
    RequireJsonContentType::class,
    ParseJsonBody::class,
    CheckTimestampSkew::class,
    VerifySignature::class,   
    ValidateSchema::class,
    IdempotencyGate::class,
];

Route::middleware($ingestMiddlewares)->group(function () {
    Route::post('/venom/ingest/messages', [WhatsappIngestController::class, 'ingest']);
    Route::post('/wpp-connect/ingest/messages', [WhatsappIngestController::class, 'ingest']);
    Route::post('/wa-automate/ingest/messages', [WhatsappIngestController::class, 'ingest']);
});



Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->post('/sms/ingest/messages', [SmsIngestController::class, 'store']);

    