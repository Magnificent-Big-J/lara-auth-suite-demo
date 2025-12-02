<?php

use App\Models\User;

return [
    'route_prefix' => 'auth',
    'mode' => 'session',

    // Tell the package which User model to use
    'user_model' => User::class,

    'features' => ['password_reset', 'two_factor', 'tokens', 'devices'],

    '2fa' => [
        'channels' => ['email'],
        'enforcement' => 'optional',        // for now: don't break login if 2FA isn’t set up
        'remember_device_days' => 30,
        'otp' => [
            'expiry_seconds' => 180,
            'throttle_per_minute' => 5,
        ],
    ],

    'tokens' => [
        'default_abilities' => ['*'],
        'expiry_minutes'    => null,        // non-expiring PAT for now (you can tighten later)
    ],

    'throttle' => [
        'login'      => 5,
        'two_factor' => 5,
        'reset'      => 5,
    ],

    'registration' => [
        'enabled'                 => true,
        'issue_token_on_register' => false,
        'default_roles'           => ['requester'],
        'default_permissions'     => [],
        'rules'                   => [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
            'roles'        => ['sometimes', 'array'],
            'roles.*'      => ['string'],
            'permissions'  => ['sometimes', 'array'],
            'permissions.*'=> ['string'],
        ],
        'register_rules_provider' => null,
    ],

    'permissions' => [
        'enabled' => true,
    ],
];
