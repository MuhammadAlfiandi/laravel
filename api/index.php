<?php

// Vercel serverless runtime: ensure writable temp directories exist.
$dirs = ['/tmp/storage/framework/views', '/tmp/storage/framework/cache', '/tmp/storage/bootstrap/cache'];
foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

// Forward requests to Laravel's front controller.
require __DIR__ . '/../public/index.php';
