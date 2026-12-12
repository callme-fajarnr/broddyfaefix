<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// MAMP/macOS melarang PHP mengalokasikan memori JIT untuk PCRE sehingga muncul
// "Allocation of JIT memory failed". Matikan JIT sebelum regex pertama dipakai.
@ini_set('pcre.jit', '0');

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
