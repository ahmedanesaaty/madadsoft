<?php
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\JwtTransfersAuth;
return Application::configure(basePath: dirname(__DIR__))
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\App\Http\Middleware\SetLocaleFromSession::class);
    $middleware->alias([
             'jwt.transfers' => JwtTransfersAuth::class,
             'employee.permission' => \App\Http\Middleware\CheckEmployeePermission::class,
         ]);
    $middleware->append(\App\Http\Middleware\ProfileRequests::class);
    // $middleware->validateCsrfTokens(except: [
    //     '/Api/register/',
    //     // '/Api/loginTwo/',
    //     '/Api/login/',
    //     '/Api/Yemengetoffer/',

    //     // '/provider/profile/available',
    //     // '/account/kit',
    //     // '/fare',
    //     // 'bill.ballance',

    //     //  'routes/walletapi.php'
    // ]);
})
->withExceptions(function (Exceptions $exceptions) {
    $exceptions->render(function (AuthenticationException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 401);
        }
    });
})->create();
