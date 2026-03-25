<?php

declare(strict_types=1);

if (!extension_loaded('openswoole')) {
    exit("Расширение openswoole не установлено.\n");
}

$server = new OpenSwoole\HTTP\Server('127.0.0.1', 9501);

$server->on('start', function () {
    echo "OpenSwoole server started at http://127.0.0.1:9501\n";
});

$server->on('request', function ($request, $response) {
    $response->header('Content-Type', 'application/json; charset=utf-8');

    $response->end(json_encode([
        'message' => 'Hello from OpenSwoole',
        'time' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE));
});

$server->start();