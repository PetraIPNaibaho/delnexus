<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entry Point
|--------------------------------------------------------------------------
|
| Vercel executes PHP serverless functions inside a read-only filesystem
| except /tmp. Ensure writable cache and storage directories exist before
| forwarding the request to Laravel's public/index.php front controller.
|
*/

$tmpDirectories = [
    '/tmp/bootstrap/cache',
    '/tmp/storage/app/private',
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/cache/locks',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($tmpDirectories as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0755, true);
    }
}

$serverlessEnvDefaults = [
    'APP_CONFIG_CACHE' => '/tmp/bootstrap/cache/config.php',
    'APP_EVENTS_CACHE' => '/tmp/bootstrap/cache/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/bootstrap/cache/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
    'VIEW_COMPILED_PATH' => '/tmp',
];

foreach ($serverlessEnvDefaults as $key => $value) {
    if (getenv($key) === false && ! isset($_ENV[$key]) && ! isset($_SERVER[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// When running on Vercel without an external database (DB_CONNECTION unset or sqlite),
// point SQLite to writable /tmp/database.sqlite so the app works immediately out of the box.
$dbConnection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');
if ($dbConnection === false || $dbConnection === '' || $dbConnection === 'sqlite') {
    $tmpSqlitePath = '/tmp/database.sqlite';
    if (! file_exists($tmpSqlitePath)) {
        @touch($tmpSqlitePath);
    }

    putenv("DB_DATABASE={$tmpSqlitePath}");
    $_ENV['DB_DATABASE'] = $tmpSqlitePath;
    $_SERVER['DB_DATABASE'] = $tmpSqlitePath;
}

// Normalize SCRIPT_NAME / PHP_SELF so Symfony/Laravel does not strip the "/api"
// prefix from application routes such as /api/check or /api/v1/public-threats.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/../public/index.php';
