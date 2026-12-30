<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['/', '/login', '/admin'] as $url) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    $response = $kernel->handle($request);
    echo $url.' => '.$response->getStatusCode().PHP_EOL;
    // reset for next request
    $kernel->terminate($request, $response);
}
