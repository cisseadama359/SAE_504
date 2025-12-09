<?php
declare(strict_types=1);

function base_path(string $path = ''): string
{
    return rtrim(dirname(__DIR__), '/') . ($path ? '/' . ltrim($path, '/') : '');
}

function render(string $view, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/views/{$view}.php";
    $content = ob_get_clean() ?: '';

    ob_start();
    $appName = $_ENV['APP_NAME'] ?? 'Ragebait IA';
    require __DIR__ . '/views/layout.php';

    return ob_get_clean() ?: '';
}

function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? $default;
}

