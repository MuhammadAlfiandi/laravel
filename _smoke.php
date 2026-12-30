<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// get login page for csrf token
$req = Illuminate\Http\Request::create('/login', 'GET');
$res = $kernel->handle($req);
echo "GET /login => ".$res->getStatusCode().PHP_EOL;
$kernel->terminate($req,$res);
