<?php
declare(strict_types=1);

use App\Controllers\ArticleController;

$controller = new ArticleController();

return [
    '/' => static fn() => $controller->home(),
    '/article' => static fn() => $controller->show($_GET['slug'] ?? null),
    '/debunk' => static fn() => $controller->debunk($_GET['slug'] ?? null, $_GET['token'] ?? null),
];

