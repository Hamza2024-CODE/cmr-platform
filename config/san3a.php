<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SAN3A National Platform Enterprise Configuration
    |--------------------------------------------------------------------------
    */

    'nin_hmac_secret' => env('NIN_HMAC_SECRET', 'default-san3a-hmac-secret-key-change-me'),

    'encryption_key_version' => env('ENCRYPTION_KEY_VERSION', 1),

    'age_limits' => [
        'min' => 15,
        'max' => 25,
    ],

    'otp' => [
        'expiry_minutes' => 10,
        'max_attempts' => 5,
        'cooldown_seconds' => 60,
        'daily_limit_per_destination' => 10,
    ],

    'idempotency' => [
        'ttl_hours' => 24,
    ],

    'document' => [
        'max_file_size_kb' => 10240, // 10MB
        'allowed_mimes' => [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ],
        'blacklisted_extensions' => [
            'php', 'phtml', 'phar', 'svg', 'htaccess', 'webconfig', 'exe', 'sh', 'bat'
        ],
    ],

];
