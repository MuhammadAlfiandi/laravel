<?php

// Vercel serverless filesystem is read-only except /tmp.
// Ensure common runtime directories exist.
$paths = [
    '/tmp/framework',
    '/tmp/framework/cache',
    '/tmp/framework/views',
    '/tmp/framework/sessions',
];
foreach ($paths as $path) {
    if (!is_dir($path)) {
        @mkdir($path, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
