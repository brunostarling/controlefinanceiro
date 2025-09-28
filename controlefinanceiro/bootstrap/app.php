<?php

use App\Core\Auth;
use App\Core\Router;
use App\Core\Session;

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'vendor_autoload.php';
require BASE_PATH . 'app/Core/helpers.php';

$envFile = BASE_PATH . '.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) {
            continue;
        }
        [$name, $value] = array_map('trim', explode('=', $line, 2));
        if ($name !== '' && !array_key_exists($name, $_SERVER)) {
            $_ENV[$name] = $value;
        }
    }
}

Session::start();

if (!empty($_ENV['APP_TIMEZONE'])) {
    date_default_timezone_set($_ENV['APP_TIMEZONE']);
}

$router = new Router();
$auth = new Auth();

require BASE_PATH . 'routes/web.php';

return [$router, $auth];
