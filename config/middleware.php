<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Middleware Configuration
    |--------------------------------------------------------------------------
    |
    | Middlewares for API authentication and authorization
    |
    */

    'session' => [
        'enabled' => true,
        'check_token_expiration' => true,
    ],

    'roles' => [
        'admin' => [
            'description' => 'Administrador del sistema',
            'permissions' => ['*'],
        ],
        'user' => [
            'description' => 'Usuario estándar',
            'permissions' => ['read', 'create_own'],
        ],
    ],

    'rate_limit' => [
        'admin' => [
            'requests' => 1000,
            'window' => 60,
        ],
        'user' => [
            'requests' => 100,
            'window' => 60,
        ],
        'guest' => [
            'requests' => 10,
            'window' => 60,
        ],
    ],

    'token' => [
        'expiration' => null, // null = never expires
        'refresh_enabled' => false,
    ],
];
