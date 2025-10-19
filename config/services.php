<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Transfers API / JWT settings
    'transfers' => [
        'base'   => env('TRANSFERS_API_BASE', env('APP_URL')),
        'jwt'    => [
            'secret' => env('TRANSFERS_JWT_SECRET', env('JWT_SECRET', '')),
            'algo'   => env('TRANSFERS_JWT_ALGO', env('JWT_ALGO', 'HS256')),
            // قائمة أسرار إضافية (CSV) لدعم مفاتيح قديمة أثناء الانتقال
            'secrets' => array_filter(array_map('trim', explode(',', (string) env('TRANSFERS_JWT_SECRETS', '')))),
            // خوارزميات مسموح بها (CSV)
            'allowed_algos' => array_filter(array_map('trim', explode(',', (string) env('TRANSFERS_JWT_ALLOWED', 'HS256,HS512')))),
            // مفاتيح عامة للتحقق من RS*/ES* (PEM أو CSV)
            'public'  => env('TRANSFERS_JWT_PUBLIC', env('JWT_PUBLIC', '')),
            'publics' => array_filter(array_map('trim', explode(',', (string) env('TRANSFERS_JWT_PUBLICS', '')))),
        ],
    ],

];
