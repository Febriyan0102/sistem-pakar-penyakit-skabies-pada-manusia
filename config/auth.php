<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */
    'guards' => [

        // ADMIN / DEFAULT
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // USER / PASIEN
        'userpasien' => [
            'driver' => 'session',
            'provider' => 'userpasien',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [

        // ADMIN
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // USER / PASIEN
        'userpasien' => [
            'driver' => 'eloquent',
            'model' => App\Models\UserPasien::class, // ganti dari Patient ke UserPasien
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'userpasiens' => [
            'provider' => 'userpasien',
            'table' => 'password_reset_tokens', // buat pasien reset password
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
