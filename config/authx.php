<?php

use App\Models\User;

return [
    'route_prefix' => 'auth',
    'mode' => 'both',
    'user_model' => User::class,
    'features' => ['password_reset', 'two_factor', 'tokens', 'devices'],
    'debug_ping' => false,
    'frontend' => [
        'password_reset_url' => env('AUTHX_FRONTEND_RESET_URL', '/auth/reset-password'),
    ],

    '2fa' => [
        'channels' => ['email', 'totp'],
        'enforcement' => 'optional',
        'remember_device_days' => 30,
        'otp' => [
            'length' => 6,
            'expiry_seconds' => 180,
            'throttle_per_minute' => 5,
        ],
        'totp_digits' => 6,
        'totp_period' => 30,
        'totp_window' => 1,
        'verification_ttl_seconds' => 600,
        'recovery_codes_count' => 8,
        // Keep demo UX simple; the Nuxt security page does not prompt for password.
        'require_password_on_manage' => false,
    ],

    'tokens' => [
        'default_abilities' => ['*'],
        'expiry_minutes' => null,
    ],

    'throttle' => [
        'login' => 5,
        'two_factor' => 5,
        'reset'      => 5,
        'decay_seconds' => 60,
    ],

    'registration' => [
        'enabled' => true,
        'issue_token_on_register' => false,
        'default_roles' => ['requester'],
        'default_permissions' => [],
        'allow_self_assign_roles' => false,
        'allow_self_assign_permissions' => false,
        'rules' => [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['string'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string'],
        ],
        'register_rules_provider' => null,
    ],

    'permissions' => [
        'enabled' => true,
        'fail_open_when_tables_missing' => false,
    ],
];
