<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/**
 * Installer-safe bootstrap for shared hosting.
 *
 * - If .env does not exist yet, force safe runtime defaults so Laravel can boot.
 * - If app is not installed and /install is requested, try removing stale cache files
 *   (config/routes/events) that may cause 404/500 on first deploy.
 */
$basePath = dirname(__DIR__);
$envPath = $basePath.'/.env';
$installedLockPath = $basePath.'/storage/app/installed.lock';
$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$isInstallRequest = str_contains($requestUri, '/install');
$isInstalled = is_file($installedLockPath);
$installerBootstrap = (! is_file($envPath)) || (! $isInstalled && $isInstallRequest);

if ($installerBootstrap) {
    // Ignore stale bootstrap caches during first web install.
    $installerCacheDir = $basePath.'/storage/framework/cache/installer-bootstrap';
    if (! is_dir($installerCacheDir)) {
        @mkdir($installerCacheDir, 0755, true);
    }

    $cachePaths = [
        'APP_CONFIG_CACHE' => $installerCacheDir.'/config.php',
        'APP_ROUTES_CACHE' => $installerCacheDir.'/routes.php',
        'APP_EVENTS_CACHE' => $installerCacheDir.'/events.php',
    ];

    foreach ($cachePaths as $key => $path) {
        putenv("{$key}={$path}");
        $_ENV[$key] = $path;
        $_SERVER[$key] = $path;
    }
}

if (! is_file($envPath)) {
    $bootstrapEnv = [
        'APP_ENV' => 'production',
        'APP_DEBUG' => 'false',
        'APP_LOCALE' => 'tr',
        'APP_FALLBACK_LOCALE' => 'en',
        'DB_CONNECTION' => 'mysql',
        'SESSION_DRIVER' => 'file',
        'CACHE_STORE' => 'file',
        'QUEUE_CONNECTION' => 'sync',
    ];

    foreach ($bootstrapEnv as $key => $value) {
        $current = getenv($key);
        if ($current === false || $current === '') {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if ($installerBootstrap) {
    $cacheFiles = [
        $basePath.'/bootstrap/cache/config.php',
        $basePath.'/bootstrap/cache/events.php',
        $basePath.'/bootstrap/cache/routes.php',
    ];

    foreach (glob($basePath.'/bootstrap/cache/routes-*.php') ?: [] as $routeCacheFile) {
        $cacheFiles[] = $routeCacheFile;
    }

    foreach ($cacheFiles as $file) {
        if (is_file($file) && is_writable($file)) {
            @unlink($file);
        }
    }
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [
            \App\Http\Middleware\EnsureInstalledMiddleware::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocaleMiddleware::class,
            \App\Http\Middleware\AccessControlMiddleware::class,
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'admin.demo.lock' => \App\Http\Middleware\AdminDemoModeLockMiddleware::class,
            'api.key' => \App\Http\Middleware\ApiKeyMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
