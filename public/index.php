<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    $maintenanceContents = file_get_contents($maintenance);

    if (is_string($maintenanceContents) && preg_match('/^\s*<\?php\s+return\s+\[/', $maintenanceContents) === 1) {
        require $maintenance;
    } else {
        error_log('Ignored invalid Laravel maintenance file: '.$maintenance);
    }
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
