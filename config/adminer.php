<?php

use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;

return [
    /*
    |--------------------------------------------------------------------------
    | Enable Adminer
    |--------------------------------------------------------------------------
    |
    */
    'enabled' => env('ADMINER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Auto Login
    |--------------------------------------------------------------------------
    |
    | Enable autologin to database
    |
    | ATTENTION: Please only enable autologin with authenticated protection
    |
    */
    'autologin' => env('ADMINER_AUTO_LOGIN', false),

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    |
    | You may customize route prefix. (default: 'adminer')
    |
    */
    'route_prefix' => env('ADMINER_ROUTE_PREFIX', 'adminer'),

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Protects Adminer. By default, nobody has access until you define the
    | 'use-adminer' gate. An empty value is refused, and an empty array
    | opens Adminer to everyone.
    |
    | Do not use the 'web' group: its CSRF check rejects Adminer's own forms,
    | which carry a separate CSRF token.
    |
    */
    'middleware' => [
        EncryptCookies::class,
        StartSession::class,
        'auth',
        'can:use-adminer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins
    |--------------------------------------------------------------------------
    |
    | Enable Adminer plugins loaded from /resources/adminer/plugins
    |
    | Example:
    |
    |   With arguments...
    |   'PluginClassName' => ['class', 'arguments', ...]
    |
    |   or with a single argument
    |   'PluginClassName' => 'argument'
    |
    |   or without arguments
    |   'PluginClassName'
    |
    */
    'plugins' => [

    ],
];
