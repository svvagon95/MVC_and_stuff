<?php

require __DIR__ . '/vendor/autoload.php';

$redis = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => '127.0.0.1',
    'port'   => 6379,
]);

$logFile = __DIR__ . '/logs/redis_consumer.log';

if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0777, true);
}

echo "Waiting for Redis messages...\n";

while (true) {
    $result = $redis->blpop(['queue:messages'], 0);

    if ($result && isset($result[1])) {
        $payload = json_decode($result[1], true);

        $line = sprintf(
            "[%s] %s\n",
            date('Y-m-d H:i:s'),
            $payload['text'] ?? 'empty message'
        );

        file_put_contents($logFile, $line, FILE_APPEND);
        echo "Processed: " . trim($line) . PHP_EOL;
    }
}