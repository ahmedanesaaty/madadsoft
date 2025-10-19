<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session.
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        //
    }

    /**
     * نجعل خطأ عدم المصادقة يرجع JSON واضح.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return response()->json([
            'message' => 'Unauthenticated.',
            'guards'  => $exception->guards(),
            'route'   => $request->method().' '.$request->path(),
            'has_authorization_header' => $request->hasHeader('Authorization'),
            'authorization_prefix'     => $request->hasHeader('Authorization') ? substr($request->header('Authorization'), 0, 24) : null,
            'hint'    => 'أرسل Authorization: Bearer <JWT> أو سجّل دخول عبر Sanctum',
        ], 401);
    }
}
