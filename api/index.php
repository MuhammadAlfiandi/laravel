<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entry Point
|--------------------------------------------------------------------------
|
| Filesystem Vercel bersifat read-only kecuali /tmp. Semua path cache, view
| terkompilasi, storage, dan database SQLite diarahkan ke /tmp SEBELUM
| Laravel melakukan bootstrap supaya tidak terjadi partial bootstrap / 500.
|
*/

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

// CWD bawaan launcher vercel-php adalah /var/task/php, bukan root proyek.
chdir(dirname(__DIR__));

define('LARAVEL_START', microtime(true));

$setEnv = static function (string $key, string $value, bool $force = true): void {
    if (! $force) {
        $current = getenv($key);
        if ($current !== false && $current !== '') {
            return;
        }
    }

    putenv($key.'='.$value);
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
};

$tmpStorage = '/tmp/storage';
$tmpBootstrapCache = '/tmp/bootstrap/cache';

foreach ([
    $tmpStorage,
    $tmpStorage.'/framework',
    $tmpStorage.'/framework/views',
    $tmpStorage.'/framework/cache',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/logs',
    $tmpBootstrapCache,
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    @chmod($dir, 0777);
}

// Pastikan semua storage_path() Laravel mengarah ke /tmp yang writable.
$setEnv('LARAVEL_STORAGE_PATH', $tmpStorage);
$setEnv('VIEW_COMPILED_PATH', $tmpStorage.'/framework/views');
$setEnv('APP_CONFIG_CACHE', $tmpBootstrapCache.'/config.php');
$setEnv('APP_EVENTS_CACHE', $tmpBootstrapCache.'/events.php');
$setEnv('APP_PACKAGES_CACHE', $tmpBootstrapCache.'/packages.php');
$setEnv('APP_ROUTES_CACHE', $tmpBootstrapCache.'/routes.php');
$setEnv('APP_SERVICES_CACHE', $tmpBootstrapCache.'/services.php');

// Nilai default yang aman untuk serverless (env dari dashboard Vercel tetap diprioritaskan).
$setEnv('APP_ENV', 'production', false);
$setEnv('APP_DEBUG', 'false', false);
// Fallback APP_KEY agar enkripsi cookie/session tidak pernah melempar error "No application encryption key".
// Key ini bersifat tetap (deterministik) supaya konsisten di semua instance serverless.
$setEnv('APP_KEY', 'base64:d6YvsZSdhG8qqKm3DKRJu0buJPUOEOC0CfT1F3E0XSk=', false);
$setEnv('LOG_CHANNEL', 'stderr', false);
$setEnv('LOG_DEPRECATIONS_CHANNEL', 'null', false);
$setEnv('SESSION_DRIVER', 'cookie', false);
$setEnv('CACHE_STORE', 'array', false);
$setEnv('CACHE_DRIVER', 'array', false);
$setEnv('QUEUE_CONNECTION', 'sync', false);

/*
|--------------------------------------------------------------------------
| SQLite fallback di /tmp jika tidak memakai database eksternal (pgsql/mysql)
|--------------------------------------------------------------------------
*/
$connection = getenv('DB_CONNECTION');
$usingTmpSqlite = false;

if ($connection === false || $connection === '' || $connection === 'sqlite') {
    $tmpDb = $tmpStorage.'/database.sqlite';

    if (! is_file($tmpDb) || (int) filesize($tmpDb) === 0) {
        $seedDb = __DIR__.'/../database/database.sqlite';

        if (is_file($seedDb) && (int) filesize($seedDb) > 0) {
            @copy($seedDb, $tmpDb);
        }

        if (! is_file($tmpDb)) {
            @touch($tmpDb);
        }
    }

    if (is_file($tmpDb)) {
        @chmod($tmpDb, 0666);
    }

    $setEnv('DB_CONNECTION', 'sqlite');
    $setEnv('DB_DATABASE', $tmpDb);
    $usingTmpSqlite = true;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader & Bootstrap Laravel
|--------------------------------------------------------------------------
*/
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Pastikan tabel & akun admin ada (auto migrate + seed bila belum ada)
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
        error_log('[vercel] Database initialization failed: '.$e->getMessage());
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
