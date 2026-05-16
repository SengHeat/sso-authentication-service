<?php

return [

    'providers' => [
        'google' => [
            'client_id'     => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect'      => env('GOOGLE_REDIRECT_URI', '/sso/google/callback'),
        ],
        'github' => [
            'client_id'     => env('GITHUB_CLIENT_ID'),
            'client_secret' => env('GITHUB_CLIENT_SECRET'),
            'redirect'      => env('GITHUB_REDIRECT_URI', '/sso/github/callback'),
        ],
        'azure' => [
            'client_id'     => env('AZURE_CLIENT_ID'),
            'client_secret' => env('AZURE_CLIENT_SECRET'),
            'redirect'      => env('AZURE_REDIRECT_URI', '/sso/azure/callback'),
            'tenant'        => env('AZURE_TENANT_ID', 'common'),
        ],
    ],

    'redirect_after_login'  => env('SSO_REDIRECT_AFTER_LOGIN', '/dashboard'),
    'redirect_after_logout' => env('SSO_REDIRECT_AFTER_LOGOUT', '/login'),

    'user_model' => env('SSO_USER_MODEL', \App\Models\User::class),

    // We register our own SSO routes in routes/web.php
    'register_routes' => false,

    'run_migrations' => true,

    'listeners' => [
        \SengHeat\LaravelSso\Events\SSOLoginSucceeded::class => [],
        \SengHeat\LaravelSso\Events\SSOLoginFailed::class    => [],
        \SengHeat\LaravelSso\Events\SSOUserCreated::class    => [],
    ],

];
