<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Prepare writable directories for Vercel serverless (only /tmp is writable)
|--------------------------------------------------------------------------
*/
$tmpStorage = '/tmp/storage';
foreach ([
    $tmpStorage,
    $tmpStorage . '/framework/views',
    $tmpStorage . '/framework/cache',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/logs',
    '/tmp/bootstrap/cache',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

/*
|--------------------------------------------------------------------------
| Use a writable SQLite database in /tmp when no external DB is configured
|--------------------------------------------------------------------------
*/
$connection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? null);
$database = getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? null);
$usingTmpSqlite = false;

if (($connection === false || $connection === null || $connection === 'sqlite') && ! $database) {
    $tmpDb = $tmpStorage . '/database.sqlite';

    if (! is_file($tmpDb)) {
        $source = __DIR__ . '/../database/database.sqlite';
        if (is_file($source)) {
            @copy($source, $tmpDb);
        } else {
            @touch($tmpDb);
        }
    }

    putenv('DB_CONNECTION=sqlite');
    putenv('DB_DATABASE=' . $tmpDb);
    $_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $tmpDb;
    $usingTmpSqlite = true;
}

/*
|--------------------------------------------------------------------------
| Check For The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Initialize database on each serverless cold start (migrate + seed once)
|--------------------------------------------------------------------------
*/
if ($usingTmpSqlite) {
    try {
        $console = $app->make(ConsoleKernel::class);
        $console->bootstrap();

        if (! Schema::hasTable('users') || ! Schema::hasTable('practice_sites')) {
            $console->call('migrate', ['--force' => true]);
            $console->call('db:seed', ['--force' => true]);
        }
    } catch (Throwable $e) {
        error_log('[vercel] Database initialization failed: ' . $e->getMessage());
    }
}

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/
$kernel = $app->make(HttpKernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
