<?php

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'visitor'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'visitors'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'visitor' => [
            'driver' => 'session',
            'provider' => 'visitors',
        ],

        'organizer' => [
            'driver' => 'session',
            'provider' => 'organizers',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        'visitors' => [
            'driver' => 'eloquent',
            'model' => App\Models\Visitor::class,
        ],

        'organizers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Organizer::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'visitors' => [
            'provider' => 'visitors',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'organizers' => [
            'provider' => 'organizers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];