<?php

use Laravel\Fortify\Fortify;

// LOGIN PAGE
Fortify::loginView(fn () => view('auth.login'));

// REGISTER PAGE
Fortify::registerView(fn () => view('auth.register'));
