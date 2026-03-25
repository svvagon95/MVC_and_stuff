<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Psr\Http\Message\ResponseInterface;
use React\EventLoop\Loop;
use React\Http\Browser;

$loop = Loop::get();
$browser = new Browser();

echo "Отправляем асинхронный запрос...\n";

$browser->get('https://jsonplaceholder.typicode.com/users')
    ->then(
        function (ResponseInterface $response) {
            echo "Ответ получен:\n";
            echo (string) $response->getBody() . PHP_EOL;
        },
        function (Throwable $e) {
            echo "Ошибка: " . $e->getMessage() . PHP_EOL;
        }
    );

$loop->run();