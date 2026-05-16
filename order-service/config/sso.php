<?php

return [

    'providers' => [],

    'redirect_after_login'  => env('SSO_REDIRECT_AFTER_LOGIN', '/dashboard'),
    'redirect_after_logout' => env('SSO_REDIRECT_AFTER_LOGOUT', '/login'),

    'user_model' => env('SSO_USER_MODEL', \App\Models\User::class),

    'register_routes' => false,

    'run_migrations' => false,

    'listeners' => [
        \SengHeat\LaravelSso\Events\SSOLoginSucceeded::class => [],
        \SengHeat\LaravelSso\Events\SSOLoginFailed::class    => [],
        \SengHeat\LaravelSso\Events\SSOUserCreated::class    => [],
    ],

];
