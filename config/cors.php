<?php

return [

    'paths' => [
        'api/*',
        'auth/*',              // <-- important: covers /auth/session/*
        'sanctum/csrf-cookie', // <-- if you ever hit this directly
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:3000', // Nuxt dev URL
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // 👇 absolutely required for cookies from SPA
    'supports_credentials' => true,
];
