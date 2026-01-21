<?php

return [

    // Session driver (file, database, redis, etc)
    'driver' => env('SESSION_DRIVER', 'file'),

    // Session lifetime in minutes
    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

    // Encrypt session data
    'encrypt' => false,

    // Session file storage location
    'files' => storage_path('framework/sessions'),

    // Database connection for session storage
    'connection' => env('SESSION_CONNECTION'),

    // DB table for sessions
    'table' => 'sessions',

    // Cache store for session drivers
    'store' => env('SESSION_STORE'),

    // Cleanup old sessions (2 in 100 chance per request)
    'lottery' => [2, 100],

    // Session cookie name
    'cookie' => env(
        'SESSION_COOKIE',
        'XSRF-TOKEN'
    ),

    // Cookie path
    'path' => '/',

    // Cookie domain
    'domain' => env('SESSION_DOMAIN'),

    // HTTPS only cookies
    'secure' => env('SESSION_SECURE_COOKIES', false),

    // HTTP only (not accessible via JS)
    'http_only' => true,

    // SameSite cookie policy (lax, strict, none)
    'same_site' => 'lax',

];
