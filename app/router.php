<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$routes = require __DIR__ . '/routes.php';

if (isset($routes[$path])) {
    echo $routes[$path]();
    return;
}

http_response_code(404);
echo render('404', ['path' => $path]);

