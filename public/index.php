<?php
declare(strict_types=1);

// PHP built-in server (php -S ... public/index.php): let it serve real files (CSS, JS, images) itself.
if (PHP_SAPI === 'cli-server') {
    $file = realpath(__DIR__ . (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'));
    if ($file !== false && is_file($file) && str_starts_with($file, __DIR__) && basename($file) !== 'index.php') {
        return false;
    }
}

require __DIR__ . '/../app/bootstrap.php';
