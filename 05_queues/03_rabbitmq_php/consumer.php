<?php

require __DIR__ . '/vendor/autoload.php';

use PhpAmqpLib\Connection\AMQPStreamConnection;

$connection = new AMQPStreamConnection('127.0.0.1', 5672, 'guest', 'guest');
$channel = $connection->channel();

$channel->queue_declare('task_queue', false, true, false, false);
$channel->basic_qos(null, 1, null);

$logFile = __DIR__ . '/rabbitmq.log';

echo "Waiting for messages...\n";

$callback = function ($msg) use ($logFile) {
    $line = sprintf("[%s] %s\n", date('Y-m-d H:i:s'), $msg->body);

    file_put_contents($logFile, $line, FILE_APPEND);

    echo "Received: " . trim($line) . PHP_EOL;

    $msg->ack();
};

$channel->basic_consume('task_queue', '', false, false, false, false, $callback);

while ($channel->is_consuming()) {
    $channel->wait();
}