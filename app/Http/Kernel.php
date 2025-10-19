protected $routeMiddleware = [
    // ...
    'jwt.transfers' => \App\Http\Middleware\JwtTransfersAuth::class,
];
