<?php

declare(strict_types=1);

[$router, $auth] = require __DIR__ . '/../bootstrap/app.php';

if (($_ENV['APP_DEBUG'] ?? 'true') === 'true') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
}

define('START_TIME', microtime(true));

$router->dispatch($_SERVER['REQUEST_METHOD'], strtok($_SERVER['REQUEST_URI'], '?') ?: '/');
