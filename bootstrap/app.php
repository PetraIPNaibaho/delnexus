<?php

use App\Http\Middleware\EnsureUserHasAuthorityRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'authority' => EnsureUserHasAuthorityRole::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request): string => route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL') !== false) {
    $vercelStoragePath = '/tmp/storage';
    $vercelDirectories = [
        '/tmp/bootstrap/cache',
        "{$vercelStoragePath}/app/private",
        "{$vercelStoragePath}/app/public",
        "{$vercelStoragePath}/framework/cache/data",
        "{$vercelStoragePath}/framework/cache/locks",
        "{$vercelStoragePath}/framework/sessions",
        "{$vercelStoragePath}/framework/testing",
        "{$vercelStoragePath}/framework/views",
        "{$vercelStoragePath}/logs",
    ];

    foreach ($vercelDirectories as $directory) {
        if (! is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }
    }

    $app->useStoragePath($vercelStoragePath);
}

return $app;
