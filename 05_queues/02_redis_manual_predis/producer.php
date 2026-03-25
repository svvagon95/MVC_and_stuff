<?php

require __DIR__ . '/vendor/autoload.php';

$redis = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => '127.0.0.1',
    'port'   => 6379,
]);

$message = [
    'text' => 'Hello from Redis queue',
    'created_at' => date('Y-m-d H:i:s'),
];

$redis->rpush('queue:messages', [json_encode($message, JSON_UNESCAPED_UNICODE)]);

echo "Message pushed to Redis queue\n";