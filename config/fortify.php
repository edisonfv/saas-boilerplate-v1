<?php

use Laravel\Fortify\Features;

/*
|--------------------------------------------------------------------------
| Laravel Fortify
|--------------------------------------------------------------------------
|
| Fortify is used only for its two-factor authentication building blocks
| (SaasCore\Models\User uses TwoFactorAuthenticatable; the tenant controllers
| call its Enable/Confirm/Disable actions and TOTP provider). Its routes are
| disabled in AppServiceProvider::register() (Fortify::ignoreRoutes()), so
| login, password reset and verification stay in the app's own controllers.
|
*/

return [

    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'email',

    'email' => 'email',

    'lowercase_usernames' => true,

    'home' => '/dashboard',

    'prefix' => '',

    'domain' => null,

    'middleware' => ['web'],

    'limiters' => [
        'login' => null,
        'two-factor' => null,
    ],

    'views' => false,

    'features' => [
        // Secrets only count once the user proves their authenticator app
        // works (two_factor_confirmed_at), so a half-finished setup can't
        // lock anyone out.
        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]),
    ],

];
