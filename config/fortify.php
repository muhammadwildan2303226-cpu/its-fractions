<?php

use Laravel\Fortify\Features;

return [

    'home' => '/redirect-by-role',

    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'email',

    'email' => 'email',

    'middleware' => ['web'],

    'views' => true,

    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
    ],
];
