<?php

return [
    'enabled' => true,

    'provider' => [
        'base_url'   => env('WHATS_BASE_URL', ''),                  // مثال: http://127.0.0.1:3000
        'socket_url' => env('WHATS_SOCKET_URL', ''),                // اختياري
        'timeout'    => (int) env('WA_JS_TIMEOUT', 20),
        'jwt_secret' => trim(env('WHATS_JWT_SECRET', env('JWT_SECRET', ''))),
    ],
];
